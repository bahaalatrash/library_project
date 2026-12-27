<?php

namespace App\Services;

use App\Exceptions\ApiException;
use App\Models\Book;
use App\Models\BorrowRequest;
use App\Models\User;
use App\Notifications\BorrowRequestStatusNotification;
use App\Notifications\NewBorrowRequestNotification;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class BorrowRequestService
{
    /**
     * Create a new class instance.
     */
    public function __construct() {}



    // days
    public function calculateDays(string $return_date)
    {

        $start = now();
        $end = Carbon::parse($return_date);

        if ($end->lessThanOrEqualTo($start)) {
            return 1;
        }


        return max(1, (int) ceil($start->diffInDays($end)));
    }
    // prices
    public function calculateTotalPrice(array $items)
    {
        $bookIds = collect($items)->pluck('book_id')->unique();
        $books = Book::query()->whereIn('id', $bookIds)->get()->keyBy('id');

        $total = 0;

        foreach ($items as $item) {
            $book = $books->get($item['book_id']);
            $days = $this->calculateDays($item['return_date']);

            $total += $book->price * $item['quantity'] * $days;
        }
        return $total;
    }





    /// api // done
    public function store(array $data, array $items)
    {
        ///add transaction/////done

        $borrowRequest =  DB::transaction(function () use ($data, $items) {

            $borrowRequest = BorrowRequest::create([
                'user_id' => auth()->id(),
                'total_price' => $this->calculateTotalPrice($items), // count price from items
                'order_date' => now(),
                'status' => 'pending',
                'address' => $data['address'],
                'payment_method' => $data['payment_method'],
                'payment_status' => 'unpaid',
            ]);

            $borrowRequest->BorrowRequestsItems()->createMany($items);
            return $borrowRequest;
        });

        $admin =  User::where('role', 'admin')->first();

        if ($admin) {
            $admin->notify(
                new NewBorrowRequestNotification($borrowRequest->load('user'))
            );
        }

        return $borrowRequest->load('BorrowRequestsItems', 'user');
    }


    public function update(array $data, array $items, BorrowRequest $borrowRequest)
    {

        return DB::transaction(function () use ($data, $items, $borrowRequest) {

            $borrowRequest->update([

                'price' => $this->calculateTotalPrice($items), // count price from items
                'date' => now(),
                'address' => $data['address'] ?? $borrowRequest->address, //undefined array key error
                'payment_method' => $data['payment_method'] ?? $borrowRequest->payment_method,

            ]);

            $borrowRequest->BorrowRequestsItems()->delete();
            $borrowRequest->BorrowRequestsItems()->createMany($items);

            return $borrowRequest->load('BorrowRequestsItems');
        });
    }




    // weeb admin   /// user for web and api
    public function updateStatus($borrowRequest, $status)
    {

        $borrowRequest->update(['status' => $status]);

        $borrowRequest->user->notify(
            new BorrowRequestStatusNotification(
                $borrowRequest,
                $status
            )
        );
    }


    public function updatePaymentStatus($borrowRequest, $paymentStatus)
    {
        $borrowRequest->update(['payment_status' => $paymentStatus]);
    }


    //done not yet
    public function sent($borrowRequest, $status)
    {
        ////remeber to lock data base when you sent or update a row in database
        $borrowRequest =  DB::transaction(function () use ($borrowRequest, $status) {

            if (!$borrowRequest->status === 'preparing') {
                throw new ApiException("Cannot sent order not in preparing list ", 400);
            }


            if ($status == 'sent' && $borrowRequest->status != 'sent') {
                $this->updateBookQuantities($borrowRequest);
            }

            $borrowRequest->update(['status' => $status]);

            return $borrowRequest;
        });


        $borrowRequest->user->notify(
            new BorrowRequestStatusNotification(
                $borrowRequest,
                $status
            )
        );
    }



    //done
    public function borrowRequestsForUser($userId)
    {
        return BorrowRequest::query()
            ->where('user_id', $userId)
            ->with('BorrowRequestsItems')
            ->latest()
            ->paginate(3);
    }



    //done
    public function index()
    {
        return BorrowRequest::query()
            ->with('BorrowRequestsItems')
            ->latest()
            ->paginate(10);
    }


    //done
    public function show(BorrowRequest $borrowRequest)
    {

        return $borrowRequest->load('BorrowRequestsItems.Book', 'user');
    }


    //// update avaliable quantity of books after borrow request is sent
    public function updateBookQuantities(BorrowRequest $borrowRequest)
    {
        DB::transaction(function () use ($borrowRequest) {


            $items = $borrowRequest->BorrowRequestsItems;

            foreach ($items as $item) {
                $book = Book::query()->whereKey($item->book_id)->lockForUpdate()->first();

                if (! $book) {
                    continue;
                }
                if ($book->available_quantity < $item->quantity) {
                    throw new ApiException(
                        "Not enough available quantity for book: {$book->title}",
                        400
                    );
                }


                $book->available_quantity -= $item->quantity;
                $book->save();
            }
        });
    }
}

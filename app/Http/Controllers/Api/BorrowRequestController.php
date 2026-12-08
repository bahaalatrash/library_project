<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\BorrowRequest;
use App\Services\BorrowRequestService;
use Illuminate\Http\Request;

class BorrowRequestController extends Controller
{
    public function __construct(protected BorrowRequestService $borrowRequestService) {}
    public function index()
    {
        return BorrowRequest::where('user_id', auth()->user()->id)->get();
    }

    public function store(
        Request $request
    ) { ///add transaction
        $borrowRequest = BorrowRequest::create([
            'user_id' => auth()->user()->id,
            'status' => 'preparing',
            'price' => $this->borrowRequestService->calculateTotalPrice($request->items), // count price from items
            'date' => now(),
            'address' => $request->address,
            'payment_method' => $request->payment_method,
            'payment_status' => 'unpaid',]);
        $borrowRequest->BorrowRequestsItems()->createMany($request->items);
    }


    public function update(Request $request, BorrowRequest $borrowRequest)
    {
        if (auth()->user()->id === $borrowRequest->user_id) {
            $borrowRequest->BorrowRequestsItems()->delete();
            $borrowRequest->BorrowRequestsItems()->createMany($request->items);
        }
    }



    public function cancel(BorrowRequest $borrowRequest)
    {
        $this->borrowRequestService->updateStatus($borrowRequest, 'cancelled');
    }





    public function show(
        BorrowRequest $borrowRequest
    ) {
        if (auth()->user()->id === $borrowRequest->user_id) {
            return $borrowRequest;
        }
        return $this->failed('Unauthorized', 403);
    }




    public function receive() {}
}

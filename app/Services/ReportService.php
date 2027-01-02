<?php

namespace App\Services;

use App\Models\BorrowRequest;
use App\Enums\BorrowRequestStatus;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class ReportService
{
    public function borrowedBooksReport(array $data): Collection
    {
        $requests = $this->orderInDate(
            $data['start_date'],
            $data['end_date']
        );

        $items = $requests
            ->pluck('borrowRequestsItems')
            ->flatten(1)
            ->filter();

        return $this->aggregateByBook($items);
    }

    public function orderInDate(string $startDate, string $endDate): Collection
    {
        $start = Carbon::parse($startDate)->startOfDay();
        $end = Carbon::parse($endDate)->endOfDay();

        return BorrowRequest::with('borrowRequestsItems.book')
            ->where('status', BorrowRequestStatus::RECEIVED->value)
            ->whereBetween('order_date', [$start, $end])
            ->get();
    }

    public function aggregateByBook(Collection $items): Collection
    {
        return $items
            ->groupBy('book_id')
            ->map(function ($bookItems) {

                $book = $bookItems->first()->book;

                return [
                    'book_title' => $book?->title ?? '—',
                    'author' => $book?->author,
                    'borrow_count' => $bookItems->count(),
                    'total_quantity' => $bookItems->sum('quantity'),
                ];
            });
    }
}

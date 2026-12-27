<?php

namespace App\Services;

use App\Models\BorrowRequest;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class ReportService
{
    public function borrowedBooksReport(array $data): Collection
    {
        $requests = $this->orderInDate($data['start_date'], $data['end_date']);

        foreach ($requests as $key => $request) {
            $status = $request->status?->value ?? $request->status;

            if ($status !== 'pending' && $status !== 'received') {
                unset($requests[$key]);
            }
        }

        $items = collect($requests)
            ->values()
            ->pluck('borrowRequestsItems')
            ->flatten(1)
            ->filter();

        return $this->aggregateByBook($items);
    }

    // helper
    public function orderInDate(string $startDate, string $endDate): array
    {
        $start = Carbon::parse($startDate)->startOfDay();
        $end = Carbon::parse($endDate)->endOfDay();

        return BorrowRequest::with('borrowRequestsItems.book')
            ->whereBetween('order_date', [$start, $end])
            ->get()
            ->all();
    }

    public function aggregateByBook(Collection $items): Collection
    {
        return $items
            ->groupBy('book_id')
            ->map(function ($bookItems) {
                $book = $bookItems->first()->book;

                return [
                    'book_title'     => $book?->title ?? $book?->name ?? '—',
                    'author'         => $book?->author,
                    'borrow_count'   => $bookItems->count(),
                    'total_quantity' => $bookItems->sum('quantity'),
                ];
            });
    }
}

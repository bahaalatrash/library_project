<?php

namespace App\Services;

use App\Models\BorrowRequestItem;

class ReportService
{
    /**
     * Create a new class instance.
     */
    public function __construct() {}
    public function borrowedBooksReport($start_date, $end_date)
    {

        return BorrowRequestItem::with('book')
            ->whereHas('borrowRequest', function ($query) {

                $query->whereIn('status', ['received','pending']);
            })
            ->whereBetween('created_at', [
                $start_date,
                $end_date
            ])
            ->get()
            ->groupBy('book_id')
            ->map(function ($items) {

                return [

                    'book_title' => $items->first()->book->title,
                    'author' => $items->first()->book->author,
                    'borrow_count' => $items->count(),
                    'total_quantity' => $items->sum('quantity')

                ];
            });
    }
}

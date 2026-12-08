<?php

namespace App\Services;

class BorrowRequestService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }


 public function calculateTotalPrice($items)
    {
        $totalPrice = 0;

        foreach ($items as $item) {
            $totalPrice += $item['price'] * $item['quantity'];
        }

        return $totalPrice;
    }
    public function updateStatus($borrowRequest, $status)
    {
        $borrowRequest->update(['status' => $status]);
    }


}

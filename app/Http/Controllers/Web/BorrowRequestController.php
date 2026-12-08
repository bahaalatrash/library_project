<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\BorrowRequest;
use App\Services\BorrowRequestService;
use Illuminate\Http\Request;

class BorrowRequestController extends Controller
{
    public function __construct(protected BorrowRequestService $borrowRequestService) {}
    public function index()
    {
        $borrowRequests = BorrowRequest::all();
        return view('borrow-requests.index', compact('borrowRequests'));
    }

    
    public function borrowrequest() {}
    public function filter(String $status)
    {
        $borrowRequests = BorrowRequest::where('status', $status)->get();
        return view('borrow-requests.index', compact('borrowRequests'));
    }

    public function updateStatus(BorrowRequest $borrowRequest, string $status)
    {
        $this->borrowRequestService->updateStatus($borrowRequest, $status);
        return redirect()->back();
    }
    public function show(BorrowRequest $borrowRequest)
    {
        $borrowRequest->load('BorrowRequestsItems');
        return view('borrow-requests.show', compact('borrowRequest'));
    }
    public function returnItem() {}
}

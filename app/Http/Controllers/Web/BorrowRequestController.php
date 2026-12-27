<?php

namespace App\Http\Controllers\Web;

use App\Enums\BorrowRequestStatus;
use App\Http\Controllers\Controller;
use App\Models\BorrowRequest;
use App\Services\BorrowRequestService;
use Illuminate\Http\Request;

class BorrowRequestController extends Controller
{
    public function __construct(protected BorrowRequestService $borrowRequestService) {}

    // done
    public function index()
    {
        $statuses = BorrowRequestStatus::cases();
        $borrowRequests = $this->borrowRequestService->index();
        return view('borrow-requests.index', compact('borrowRequests', 'statuses'));
    }


    ///// try to solve statuses issue /bahaa 24/12



    ///done partly

    public function filter(String $status)
    {
        $borrowRequests = BorrowRequest::where('status', $status)->paginate(10);
        $statuses = BorrowRequestStatus::cases();
        return view('borrow-requests.index', compact('borrowRequests', 'statuses'));
    }



    ///new and done
    public function updateStatus(BorrowRequest $borrowRequest, string $status)
    {
        if ($status === 'sent') {
            $this->borrowRequestService->sent($borrowRequest, 'sent');
        } else {
            $this->borrowRequestService->updateStatus($borrowRequest, $status);
        }
        return redirect()->back();
    }
    //done
    public function updatePaymentStatus(BorrowRequest $borrowRequest, string $paymentStatus)
    {
        $this->borrowRequestService->updatePaymentStatus($borrowRequest, $paymentStatus);
        return redirect()->back();
    }



    //done
    public function show(BorrowRequest $borrowRequest)
    {
        $borrowRequest = $this->borrowRequestService->show($borrowRequest);

        return view('borrow-requests.show', compact('borrowRequest'));
    }








    public function returnItem() {}
}

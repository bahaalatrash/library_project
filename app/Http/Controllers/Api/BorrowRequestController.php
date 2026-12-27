<?php

namespace App\Http\Controllers\Api;

use App\Exceptions\ApiException;
use App\Http\Controllers\Controller;
use App\Http\Requests\BorrowRequestStoreRequest;
use App\Http\Requests\BorrowRequestUpdateRequest;
use App\Models\BorrowRequest;
use App\Services\BorrowRequestService;
use Illuminate\Http\Request;

class BorrowRequestController extends Controller
{
    public function __construct(protected BorrowRequestService $borrowRequestService) {}



    //// all requests for a logined user
    //done no edits
    public function index()
    {
        $borrowRequests = $this->borrowRequestService->borrowRequestsForUser(auth()->id());
        if ($borrowRequests->isEmpty()) {
            return $this->failed('No borrow requests found for this user', 404);
        }
        return $this->success('Borrow requests found', $borrowRequests);
    }



    ///done no edits

    public function show(BorrowRequest $borrowRequest)
    {
        if (auth()->user()->id === $borrowRequest->user_id) {
            return $this->success('Borrow request found', $borrowRequest);
        }
        return $this->failed('Unauthorized', 403);
    }




    ///done no edits
    public function store(BorrowRequestStoreRequest $request)
    {
        $data = $request->validated();
        $borrowRequest = $this->borrowRequestService->store($data, $data['items']);
        return $this->success('Borrow request created successfully', $borrowRequest, 201);
    }

    /// need logic
    public function update(BorrowRequestUpdateRequest $request, BorrowRequest $borrowRequest)
    {
        if (auth()->user()->id !== $borrowRequest->user_id) {
            throw new ApiException("Unauthorized", 403);

        }
          $data = $request->validated();
          $borrowRequest = $this->borrowRequestService->update($data, $data['items'], $borrowRequest);
          return $this->success('Borrow request updated successfully', $borrowRequest,200);
    }









    ///add policy for cancel later  /// for now just check if the user is the owner of the borrow request
    //done no edits
    public function cancel(BorrowRequest $borrowRequest)
    {

        if (auth()->user()->id === $borrowRequest->user_id) {
            $this->borrowRequestService->updateStatus($borrowRequest, 'cancelled');
            return $this->success('Borrow request cancelled', $borrowRequest);
        }
        return $this->failed('Unauthorized', 403);
    }


//make them one function


    public function receive(BorrowRequest $borrowRequest) {
           if (auth()->user()->id === $borrowRequest->user_id) {
            $this->borrowRequestService->updateStatus($borrowRequest, 'received');
            return $this->success('Borrow request received', $borrowRequest);
        }
        return $this->failed('Unauthorized', 403);
    }
    
}

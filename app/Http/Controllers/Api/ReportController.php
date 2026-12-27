<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\BorrowedBooksReportRequest;
use App\Services\ReportService;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function __construct(protected ReportService $reportService) {}

    public function borrowedBooksReport(BorrowedBooksReportRequest $request)
    {

        $data = $request->validated();
        $report = $this->reportService->borrowedBooksReport($data['start_date'], $data['end_date']);


        return response()->json([

            "message" => 'success',
            "data" => $report

        ]);
    }
}

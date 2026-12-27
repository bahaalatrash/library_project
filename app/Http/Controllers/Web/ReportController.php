<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\BorrowedBooksReportRequest;
use App\Services\ReportService;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function __construct(protected ReportService $reportService) {}

    public function borrowedBooksReport(BorrowedBooksReportRequest $request)
    {

        $start_date = $request->start_date;
        $end_date = $request->end_date;
        $report = collect();

        if ($start_date && $end_date) {

            $report = $this->reportService->borrowedBooksReport($start_date, $end_date);
        }

        return view('reports.index', compact('report', 'start_date', 'end_date'));
    }
}

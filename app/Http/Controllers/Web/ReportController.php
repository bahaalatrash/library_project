<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\BorrowedBooksReportRequest;
use App\Services\ReportService;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function __construct(protected ReportService $reportService) {}


    public function index()
    {
        $report = collect(); /// an empty collection
        return view('reports.index', compact('report'));
    }

    public function borrowedBooksReport(BorrowedBooksReportRequest $request)
    {

        $data = $request->validated();

        $report = $this->reportService->borrowedBooksReport(
            $data
        );

        return view('reports.index', compact('report'));
    }
}

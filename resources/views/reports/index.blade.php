@extends('layouts.app')

@section('content')

    <div class="container">

        <h2 class="mb-4">Borrowed Books Report</h2>

        {{-- Date Filter --}}
        <form action="{{ route('reports.borrowed-books') }}" method="GET">

            <div class="row">

                <div class="col-md-4">
                    <label>Start Date</label>
                    <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}" required>
                </div>

                <div class="col-md-4">
                    <label>End Date</label>
                    <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}" required>
                </div>

                <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary">
                        Generate Report
                    </button>
                </div>

            </div>

        </form>

        <hr>

        {{-- Report Table --}}
        @if ($report->isNotEmpty())
            <table class="table table-bordered table-striped">

                <thead>
                    <tr>
                        <th>Book Title</th>
                        <th>Author</th>
                        <th>Borrow Count</th>
                        <th>Total Quantity</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach ($report as $item)
                        <tr>
                            <td>{{ $item['book_title'] }}</td>
                            <td>{{ $item['author'] }}</td>
                            <td>{{ $item['borrow_count'] }}</td>
                            <td>{{ $item['total_quantity'] }}</td>
                        </tr>
                    @endforeach

                </tbody>

            </table>
        @elseif(request()->filled('start_date') && request()->filled('end_date'))
            <div class="alert alert-info">
                No borrowed books found during this period.
            </div>
        @endif

    </div>

@endsection

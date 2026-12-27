@extends('layouts.app')
@section('content')
  {{-- Date Filter --}}
        <form action="{{ route('reports.borrowed') }}" method="POST">
            @csrf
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
@endsection

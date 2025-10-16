@extends('layouts.app')

@section('title', 'Expenses Report')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Expenses Report</h3>
                    <button onclick="window.print()" class="btn btn-primary">
                        <i class="fas fa-print"></i> Print Report
                    </button>
                </div>

                <div class="card-body">
                    <!-- Filter Form -->
                    <form method="GET" class="mb-4">
                        <div class="row">
                            <div class="col-md-4">
                                <label for="date_from">From Date:</label>
                                <input type="date" name="date_from" id="date_from" class="form-control" value="{{ $dateFrom }}">
                            </div>
                            <div class="col-md-4">
                                <label for="date_to">To Date:</label>
                                <input type="date" name="date_to" id="date_to" class="form-control" value="{{ $dateTo }}">
                            </div>
                            <div class="col-md-4 d-flex align-items-end">
                                <button type="submit" class="btn btn-info">Filter</button>
                            </div>
                        </div>
                    </form>

                    <!-- Summary Cards -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="card bg-danger text-white">
                                <div class="card-body">
                                    <h5>Total Expenses</h5>
                                    <h3>{{ $summary['total_expenses'] ?? 0 }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-warning text-white">
                                <div class="card-body">
                                    <h5>Total Amount</h5>
                                    <h3>{{ number_format($summary['total_amount'] ?? 0, 2) }} ج.م </h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-info text-white">
                                <div class="card-body">
                                    <h5>Average Expense</h5>
                                    <h3>{{ number_format($summary['average_amount'] ?? 0, 2) }} ج.م </h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-secondary text-white">
                                <div class="card-body">
                                    <h5>This Month</h5>
                                    <h3>{{ number_format($summary['this_month'] ?? 0, 2) }} ج.م </h3>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Category Breakdown -->
                    @if(isset($summary['by_category']) && count($summary['by_category']) > 0)
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5>Expenses by Category</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        @foreach($summary['by_category'] as $category => $amount)
                                        <div class="col-md-3 mb-2">
                                            <div class="d-flex justify-content-between">
                                                <span>{{ $category }}:</span>
                                                <strong>ج.م{{ number_format($amount, 2) }}</strong>
                                            </div>
                                        </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Expenses Table -->
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="thead-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Date</th>
                                    <th>Description</th>
                                    <th>Category</th>
                                    <th>Amount</th>
                                    <th>Worker</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($expenses as $expense)
                                <tr>
                                    <td>{{ $expense->id }}</td>
                                    <td>{{ $expense->created_at->format('Y-m-d') }}</td>
                                    <td>{{ $expense->description ?? 'N/A' }}</td>
                                    <td>{{ $expense->category ?? 'General' }}</td>
                                    <td>{{ number_format($expense->amount, 2) }} ج.م</td>
                                    <td>{{ $expense->worker->name ?? 'N/A' }}</td>
                                    <td>
                                        <span class="badge badge-{{ $expense->status === 'approved' ? 'success' : ($expense->status === 'pending' ? 'warning' : 'danger') }}">
                                            {{ ucfirst($expense->status ?? 'pending') }}
                                        </span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center">No expenses found for the selected period.</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
@media print {
    .btn, .card-header .btn, form {
        display: none !important;
    }
    .card {
        border: none !important;
        box-shadow: none !important;
    }
    .card-header {
        background: none !important;
        border: none !important;
    }
}
</style>
@endsection

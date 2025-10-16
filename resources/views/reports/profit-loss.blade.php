@extends('layouts.app')

@section('title', 'Profit & Loss Report')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Profit & Loss Report</h3>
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
                            <div class="card bg-success text-white">
                                <div class="card-body">
                                    <h5>Total Revenue</h5>
                                    <h3>${{ number_format($data['total_revenue'] ?? 0, 2) }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-danger text-white">
                                <div class="card-body">
                                    <h5>Total Expenses</h5>
                                    <h3>${{ number_format($data['total_all_expenses'] ?? 0, 2) }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-warning text-white">
                                <div class="card-body">
                                    <h5>Total Purchases</h5>
                                    <h3>${{ number_format($data['total_purchases'] ?? 0, 2) }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-{{ ($data['net_profit'] ?? 0) >= 0 ? 'primary' : 'danger' }} text-white">
                                <div class="card-body">
                                    <h5>Net Profit</h5>
                                    <h3>${{ number_format($data['net_profit'] ?? 0, 2) }}</h3>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Detailed Breakdown -->
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header bg-success text-white">
                                    <h5>Revenue Breakdown</h5>
                                </div>
                                <div class="card-body">
                                    <table class="table table-sm">
                                        <tr>
                                            <td>Orders Revenue:</td>
                                            <td class="text-right">${{ number_format($data['orders_revenue'] ?? 0, 2) }}</td>
                                        </tr>
                                        <tr>
                                            <td>Payments Received:</td>
                                            <td class="text-right">${{ number_format($data['revenue'] ?? 0, 2) }}</td>
                                        </tr>
                                        <tr>
                                            <td>Other Income:</td>
                                            <td class="text-right">${{ number_format($data['other_income'] ?? 0, 2) }}</td>
                                        </tr>
                                        <tr class="font-weight-bold border-top">
                                            <td>Total Revenue:</td>
                                            <td class="text-right">${{ number_format($data['total_revenue'] ?? 0, 2) }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header bg-danger text-white">
                                    <h5>Expenses Breakdown</h5>
                                </div>
                                <div class="card-body">
                                    <table class="table table-sm">
                                        <tr>
                                            <td>Worker Expenses:</td>
                                            <td class="text-right">${{ number_format($data['worker_expenses'] ?? 0, 2) }}</td>
                                        </tr>
                                        <tr>
                                            <td>Operational Expenses:</td>
                                            <td class="text-right">${{ number_format($data['operational_expenses'] ?? 0, 2) }}</td>
                                        </tr>
                                        <tr>
                                            <td>Purchases:</td>
                                            <td class="text-right">${{ number_format($data['total_purchases'] ?? 0, 2) }}</td>
                                        </tr>
                                        <tr>
                                            <td>Other Expenses:</td>
                                            <td class="text-right">${{ number_format($data['other_expenses'] ?? 0, 2) }}</td>
                                        </tr>
                                        <tr class="font-weight-bold border-top">
                                            <td>Total Expenses:</td>
                                            <td class="text-right">${{ number_format($data['total_all_expenses'] ?? 0, 2) }}</td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Profit Analysis -->
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header bg-primary text-white">
                                    <h5>Profit Analysis</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="text-center">
                                                <h6>Gross Profit</h6>
                                                <h4 class="text-{{ ($data['gross_profit'] ?? 0) >= 0 ? 'success' : 'danger' }}">
                                                    ${{ number_format($data['gross_profit'] ?? 0, 2) }}
                                                </h4>
                                                <small class="text-muted">Revenue - Direct Costs</small>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="text-center">
                                                <h6>Operating Profit</h6>
                                                <h4 class="text-{{ ($data['operating_profit'] ?? 0) >= 0 ? 'success' : 'danger' }}">
                                                    ${{ number_format($data['operating_profit'] ?? 0, 2) }}
                                                </h4>
                                                <small class="text-muted">Gross Profit - Operating Expenses</small>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="text-center">
                                                <h6>Net Profit</h6>
                                                <h4 class="text-{{ ($data['net_profit'] ?? 0) >= 0 ? 'success' : 'danger' }}">
                                                    ${{ number_format($data['net_profit'] ?? 0, 2) }}
                                                </h4>
                                                <small class="text-muted">Operating Profit - All Expenses</small>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mt-3">
                                        <div class="col-md-6">
                                            <h6>Profit Margin: 
                                                <span class="text-{{ ($data['profit_margin'] ?? 0) >= 0 ? 'success' : 'danger' }}">
                                                    {{ number_format($data['profit_margin'] ?? 0, 2) }}%
                                                </span>
                                            </h6>
                                        </div>
                                        <div class="col-md-6">
                                            <h6>ROI: 
                                                <span class="text-{{ ($data['roi'] ?? 0) >= 0 ? 'success' : 'danger' }}">
                                                    {{ number_format($data['roi'] ?? 0, 2) }}%
                                                </span>
                                            </h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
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
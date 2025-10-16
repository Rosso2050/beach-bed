@extends('layouts.app')

@section('title', 'Dashboard Summary')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Dashboard Summary</h3>
                    <button onclick="window.print()" class="btn btn-primary">
                        <i class="fas fa-print"></i> Print Summary
                    </button>
                </div>
                
                <div class="card-body">
                    <!-- Orders Summary -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h4 class="mb-3">Orders Overview</h4>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-primary text-white">
                                <div class="card-body text-center">
                                    <i class="fas fa-shopping-cart fa-2x mb-2"></i>
                                    <h5>Total Orders</h5>
                                    <h3>{{ $data['orders']['total'] }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-info text-white">
                                <div class="card-body text-center">
                                    <i class="fas fa-calendar-alt fa-2x mb-2"></i>
                                    <h5>This Month</h5>
                                    <h3>{{ $data['orders']['this_month'] }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-warning text-white">
                                <div class="card-body text-center">
                                    <i class="fas fa-cogs fa-2x mb-2"></i>
                                    <h5>In Production</h5>
                                    <h3>{{ $data['orders']['in_production'] }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-success text-white">
                                <div class="card-body text-center">
                                    <i class="fas fa-truck fa-2x mb-2"></i>
                                    <h5>Ready for Delivery</h5>
                                    <h3>{{ $data['orders']['ready_for_delivery'] }}</h3>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Financial Summary -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h4 class="mb-3">Financial Overview</h4>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-success text-white">
                                <div class="card-body text-center">
                                    <i class="fas fa-dollar-sign fa-2x mb-2"></i>
                                    <h5>Total Revenue</h5>
                                    <h3>${{ number_format($data['financial']['total_revenue'], 2) }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-info text-white">
                                <div class="card-body text-center">
                                    <i class="fas fa-chart-line fa-2x mb-2"></i>
                                    <h5>Revenue This Month</h5>
                                    <h3>${{ number_format($data['financial']['revenue_this_month'], 2) }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-warning text-white">
                                <div class="card-body text-center">
                                    <i class="fas fa-clock fa-2x mb-2"></i>
                                    <h5>Outstanding Amount</h5>
                                    <h3>${{ number_format($data['financial']['total_outstanding'], 2) }}</h3>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Expenses and Profit -->
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <div class="card bg-danger text-white">
                                <div class="card-body text-center">
                                    <i class="fas fa-receipt fa-2x mb-2"></i>
                                    <h5>Total Expenses</h5>
                                    <h3>${{ number_format($data['financial']['total_expenses'], 2) }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-secondary text-white">
                                <div class="card-body text-center">
                                    <i class="fas fa-calendar-check fa-2x mb-2"></i>
                                    <h5>Expenses This Month</h5>
                                    <h3>${{ number_format($data['financial']['expenses_this_month'], 2) }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card bg-{{ $data['financial']['net_profit_this_month'] >= 0 ? 'primary' : 'danger' }} text-white">
                                <div class="card-body text-center">
                                    <i class="fas fa-chart-pie fa-2x mb-2"></i>
                                    <h5>Net Profit This Month</h5>
                                    <h3>${{ number_format($data['financial']['net_profit_this_month'], 2) }}</h3>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Resources Summary -->
                    <div class="row mb-4">
                        <div class="col-12">
                            <h4 class="mb-3">Resources Overview</h4>
                        </div>
                        <div class="col-md-6">
                            <div class="card bg-gradient-primary text-white">
                                <div class="card-body text-center">
                                    <i class="fas fa-users fa-2x mb-2"></i>
                                    <h5>Active Clients</h5>
                                    <h3>{{ $data['resources']['total_clients'] }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card bg-gradient-success text-white">
                                <div class="card-body text-center">
                                    <i class="fas fa-hard-hat fa-2x mb-2"></i>
                                    <h5>Active Workers</h5>
                                    <h3>{{ $data['resources']['total_workers'] }}</h3>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Key Performance Indicators -->
                    <div class="row">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header bg-dark text-white">
                                    <h5>Key Performance Indicators</h5>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-3">
                                            <div class="text-center">
                                                <h6>Average Order Value</h6>
                                                <h4 class="text-primary">
                                                    ${{ $data['orders']['total'] > 0 ? number_format($data['financial']['total_revenue'] / $data['orders']['total'], 2) : '0.00' }}
                                                </h4>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="text-center">
                                                <h6>Monthly Growth</h6>
                                                <h4 class="text-success">
                                                    {{ $data['orders']['this_month'] }}
                                                </h4>
                                                <small class="text-muted">Orders this month</small>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="text-center">
                                                <h6>Production Efficiency</h6>
                                                <h4 class="text-info">
                                                    {{ $data['orders']['total'] > 0 ? number_format(($data['orders']['ready_for_delivery'] / $data['orders']['total']) * 100, 1) : '0.0' }}%
                                                </h4>
                                                <small class="text-muted">Ready for delivery</small>
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="text-center">
                                                <h6>Profit Margin</h6>
                                                <h4 class="text-{{ $data['financial']['net_profit_this_month'] >= 0 ? 'success' : 'danger' }}">
                                                    {{ $data['financial']['revenue_this_month'] > 0 ? number_format(($data['financial']['net_profit_this_month'] / $data['financial']['revenue_this_month']) * 100, 1) : '0.0' }}%
                                                </h4>
                                                <small class="text-muted">This month</small>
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
</div>

<style>
@media print {
    .btn, .card-header .btn {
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

.bg-gradient-primary {
    background: linear-gradient(45deg, #007bff, #0056b3) !important;
}

.bg-gradient-success {
    background: linear-gradient(45deg, #28a745, #1e7e34) !important;
}
</style>
@endsection
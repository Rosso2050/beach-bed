@extends('layouts.app')

@section('title', 'لوحة التحكم - نظام إدارة الشركة')

@section('page-header')
    <div class="page-title">
        <h1><i class="fas fa-tachometer-alt"></i> لوحة التحكم</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item active" aria-current="page">الرئيسية</li>
            </ol>
        </nav>
    </div>
@endsection

@section('content')
    <!-- Incomplete Work Warning -->
    @if(session('warning') && session('incomplete_work'))
        <div class="alert alert-warning alert-dismissible fade show mb-4" role="alert">
            <div class="d-flex align-items-center">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <div>
                    <strong>تنبيه:</strong> {{ session('warning') }}
                    <ul class="mb-0 mt-2">
                        @foreach(session('incomplete_work') as $type => $work)
                            <li>{{ $work['message'] }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-right-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col me-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                إجمالي الطلبات
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total_orders'] ?? 0 }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-shopping-cart fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-right-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col me-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                الإيرادات الشهرية
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ number_format($stats['monthly_revenue'] ?? 0, 2) }} ج.م
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-dollar-sign fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-right-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col me-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                الطلبات تحت الإنتاج
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['in_production'] ?? 0 }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-cogs fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-right-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col me-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                المبالغ المستحقة
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                {{ number_format($stats['outstanding_amount'] ?? 0, 2) }} ج.م
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-exclamation-triangle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row mb-4">
        <!-- Revenue Chart -->
        <div class="col-xl-8 col-lg-7">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">الإيرادات الشهرية</h6>
                </div>
                <div class="card-body">
                    <div class="chart-area">
                        <canvas id="revenueChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pie Chart -->
        <div class="col-xl-4 col-lg-5">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">توزيع الطلبات</h6>
                </div>
                <div class="card-body">
                    <div class="chart-pie pt-4 pb-2">
                        <canvas id="orderStatusChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Activities -->
    <div class="row">
        <!-- Recent Orders -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">أحدث الطلبات</h6>
                </div>
                <div class="card-body">
                    @if(isset($recent_orders) && count($recent_orders) > 0)
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                <tr>
                                    <th>رقم الطلب</th>
                                    <th>العميل</th>
                                    <th>القيمة</th>
                                    <th>الحالة</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($recent_orders as $order)
                                    <tr>
                                        <td>{{ $order->order_number }}</td>
                                        <td>{{ $order->client->name }}</td>
                                        <td>{{ number_format($order->total_amount, 2) }} ج.م</td>
                                        <td>
                                        <span class="badge bg-{{ $order->status == 'delivered' ? 'success' : ($order->status == 'in_production' ? 'warning' : 'info') }}">
                                            {{ $order->status_name }}
                                        </span>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted text-center">لا توجد طلبات حديثة</p>
                    @endif
                </div>
            </div>
        </div>

        <!-- Recent Expenses -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">أحدث المصروفات</h6>
                </div>
                <div class="card-body">
                    @if(isset($recent_expenses) && count($recent_expenses) > 0)
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                <tr>
                                    <th>الوصف</th>
                                    <th>الفئة</th>
                                    <th>المبلغ</th>
                                    <th>التاريخ</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($recent_expenses as $expense)
                                    <tr>
                                        <td>{{ $expense->description }}</td>
                                        <td>{{ $expense->category_name }}</td>
                                        <td>{{ number_format($expense->amount, 2) }} ج.م</td>
                                        <td>{{ $expense->expense_date->format('Y/m/d') }}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted text-center">لا توجد مصروفات حديثة</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row">
        <div class="col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">إجراءات سريعة</h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 mb-3">
                            <a href="{{ route('orders.create') }}" class="btn btn-primary btn-lg w-100">
                                <i class="fas fa-plus me-2"></i>
                                طلب جديد
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="{{ route('clients.create') }}" class="btn btn-success btn-lg w-100">
                                <i class="fas fa-user-plus me-2"></i>
                                عميل جديد
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="{{ route('expenses.create') }}" class="btn btn-warning btn-lg w-100">
                                <i class="fas fa-money-bill me-2"></i>
                                مصروف جديد
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="{{ route('purchases.create') }}" class="btn btn-info btn-lg w-100">
                                <i class="fas fa-box me-2"></i>
                                مشتريات جديدة
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="{{ route('worker-hours.create') }}" class="btn btn-secondary btn-lg w-100">
                                <i class="fas fa-clock me-2"></i>
                                ساعات عمل
                            </a>
                        </div>
                        <div class="col-md-3 mb-3">
                            <a href="{{ route('worker-hours.bulk-create') }}" class="btn btn-outline-secondary btn-lg w-100">
                                <i class="fas fa-users-clock me-2"></i>
                                تسجيل جماعي
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <?php
    $chart_data_revenue = json_encode($chart_data['revenue']);
    $chart_data_expenses = json_encode($chart_data['expenses']);
    $chart_data_labels = json_encode($chart_data['revenue_labels']);
    $chart_data_order_status = json_encode($chart_data['order_status']);
    ?>
    <script>
        // Revenue Chart
        const revenueCtx = document.getElementById('revenueChart').getContext('2d');
        const revenueChart = new Chart(revenueCtx, {
            type: 'line',
            data: {
                labels: {!! $chart_data_labels !!},
                datasets: [{
                    label: 'الإيرادات',
                    data: {!! $chart_data_revenue !!},
                    borderColor: 'rgb(75, 192, 192)',
                    backgroundColor: 'rgba(75, 192, 192, 0.2)',
                    tension: 0.1,
                    fill: false
                }, {
                    label: 'المصروفات',
                    data: {!! $chart_data_expenses !!},
                    borderColor: 'rgb(255, 99, 132)',
                    backgroundColor: 'rgba(255, 99, 132, 0.2)',
                    tension: 0.1,
                    fill: false
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: true,
                        position: 'top'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return value.toLocaleString() + ' ج.م';
                            }
                        }
                    }
                },
                interaction: {
                    intersect: false,
                    mode: 'index'
                },
                plugins: {
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return context.dataset.label + ': ' + context.parsed.y.toLocaleString() + ' ج.م';
                            }
                        }
                    }
                }
            }
        });

        // Order Status Chart
        const statusCtx = document.getElementById('orderStatusChart').getContext('2d');
        const statusChart = new Chart(statusCtx, {
            type: 'doughnut',
            data: {
                labels: ['تحت الإنتاج', 'جاهز للتسليم', 'تم التسليم'],
                datasets: [{
                    data: {!! $chart_data_order_status !!},
                    backgroundColor: [
                        '#f6c23e',
                        '#36b9cc',
                        '#1cc88a'
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    </script>
@endpush

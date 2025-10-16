@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>تقرير الطلبات</h4>
                    <div class="d-flex gap-2">
                        <button onclick="window.print()" class="btn btn-secondary">
                            <i class="fas fa-print"></i> طباعة
                        </button>
                        <a href="{{ route('dashboard') }}" class="btn btn-primary">العودة للوحة التحكم</a>
                    </div>
                </div>

                <div class="card-body">
                    <!-- Filter Form -->
                    <form method="GET" action="{{ route('reports.orders') }}" class="mb-4">
                        <div class="row">
                            <div class="col-md-3">
                                <label for="date_from" class="form-label">من تاريخ</label>
                                <input type="date" class="form-control" id="date_from" name="date_from" 
                                       value="{{ $dateFrom }}">
                            </div>
                            <div class="col-md-3">
                                <label for="date_to" class="form-label">إلى تاريخ</label>
                                <input type="date" class="form-control" id="date_to" name="date_to" 
                                       value="{{ $dateTo }}">
                            </div>
                            <div class="col-md-3">
                                <label for="status" class="form-label">الحالة</label>
                                <select class="form-select" id="status" name="status">
                                    <option value="">جميع الحالات</option>
                                    <option value="pending" {{ $status == 'pending' ? 'selected' : '' }}>في الانتظار</option>
                                    <option value="in_production" {{ $status == 'in_production' ? 'selected' : '' }}>قيد الإنتاج</option>
                                    <option value="ready_for_delivery" {{ $status == 'ready_for_delivery' ? 'selected' : '' }}>جاهز للتسليم</option>
                                    <option value="delivered" {{ $status == 'delivered' ? 'selected' : '' }}>تم التسليم</option>
                                    <option value="cancelled" {{ $status == 'cancelled' ? 'selected' : '' }}>ملغي</option>
                                </select>
                            </div>
                            <div class="col-md-3 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary me-2">تطبيق الفلتر</button>
                                <a href="{{ route('reports.orders') }}" class="btn btn-outline-secondary">إعادة تعيين</a>
                            </div>
                        </div>
                    </form>

                    @if($dateFrom || $dateTo || $status)
                        <div class="alert alert-info">
                            <strong>فلاتر التقرير:</strong>
                            @if($dateFrom && $dateTo)
                                من {{ \Carbon\Carbon::parse($dateFrom)->format('d/m/Y') }} إلى {{ \Carbon\Carbon::parse($dateTo)->format('d/m/Y') }}
                            @elseif($dateFrom)
                                من {{ \Carbon\Carbon::parse($dateFrom)->format('d/m/Y') }}
                            @elseif($dateTo)
                                حتى {{ \Carbon\Carbon::parse($dateTo)->format('d/m/Y') }}
                            @endif
                            @if($status)
                                - الحالة: 
                                @switch($status)
                                    @case('pending') في الانتظار @break
                                    @case('in_production') قيد الإنتاج @break
                                    @case('ready_for_delivery') جاهز للتسليم @break
                                    @case('delivered') تم التسليم @break
                                    @case('cancelled') ملغي @break
                                @endswitch
                            @endif
                        </div>
                    @endif

                    <!-- Summary Cards -->
                    <div class="row mb-4">
                        <div class="col-md-2">
                            <div class="card bg-primary text-white">
                                <div class="card-body text-center">
                                    <h5 class="card-title">إجمالي الطلبات</h5>
                                    <h3>{{ $summary['total_orders'] }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="card bg-success text-white">
                                <div class="card-body text-center">
                                    <h5 class="card-title">القيمة الإجمالية</h5>
                                    <h3>{{ number_format($summary['total_value'], 0) }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="card bg-info text-white">
                                <div class="card-body text-center">
                                    <h5 class="card-title">المبلغ المدفوع</h5>
                                    <h3>{{ number_format($summary['total_paid'], 0) }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="card bg-warning text-white">
                                <div class="card-body text-center">
                                    <h5 class="card-title">قيد الإنتاج</h5>
                                    <h3>{{ $summary['in_production'] }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="card bg-secondary text-white">
                                <div class="card-body text-center">
                                    <h5 class="card-title">جاهز للتسليم</h5>
                                    <h3>{{ $summary['ready_for_delivery'] }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="card bg-dark text-white">
                                <div class="card-body text-center">
                                    <h5 class="card-title">تم التسليم</h5>
                                    <h3>{{ $summary['delivered'] }}</h3>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Status Summary Chart -->
                    @if($statusSummary->count() > 0)
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header">
                                        <h5>توزيع الطلبات حسب الحالة</h5>
                                    </div>
                                    <div class="card-body">
                                        <canvas id="statusChart" width="400" height="200"></canvas>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-header">
                                        <h5>ملخص الحالات</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table table-sm">
                                                <thead>
                                                    <tr>
                                                        <th>الحالة</th>
                                                        <th>العدد</th>
                                                        <th>القيمة الإجمالية</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($statusSummary as $statusData)
                                                        <tr>
                                                            <td>
                                                                @switch($statusData->status)
                                                                    @case('pending') في الانتظار @break
                                                                    @case('in_production') قيد الإنتاج @break
                                                                    @case('ready_for_delivery') جاهز للتسليم @break
                                                                    @case('delivered') تم التسليم @break
                                                                    @case('cancelled') ملغي @break
                                                                @endswitch
                                                            </td>
                                                            <td>{{ $statusData->count }}</td>
                                                            <td>{{ number_format($statusData->total_value, 2) }} ج.م</td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Orders Table -->
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>رقم الطلب</th>
                                    <th>العميل</th>
                                    <th>مندوب المبيعات</th>
                                    <th>تاريخ الطلب</th>
                                    <th>الحالة</th>
                                    <th>القيمة الإجمالية</th>
                                    <th>المبلغ المدفوع</th>
                                    <th>المتبقي</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($orders as $order)
                                    <tr>
                                        <td>
                                            <a href="{{ route('orders.show', $order->id) }}" class="text-decoration-none">
                                                #{{ $order->id }}
                                            </a>
                                        </td>
                                        <td>{{ $order->client->name }}</td>
                                        <td>{{ $order->salesRep->name ?? '-' }}</td>
                                        <td>{{ $order->created_at->format('d/m/Y') }}</td>
                                        <td>
                                            @switch($order->status)
                                                @case('pending')
                                                    <span class="badge bg-warning">في الانتظار</span>
                                                    @break
                                                @case('in_production')
                                                    <span class="badge bg-info">قيد الإنتاج</span>
                                                    @break
                                                @case('ready_for_delivery')
                                                    <span class="badge bg-primary">جاهز للتسليم</span>
                                                    @break
                                                @case('delivered')
                                                    <span class="badge bg-success">تم التسليم</span>
                                                    @break
                                                @case('cancelled')
                                                    <span class="badge bg-danger">ملغي</span>
                                                    @break
                                            @endswitch
                                        </td>
                                        <td>{{ number_format($order->total_amount, 2) }} ج.م</td>
                                        <td>{{ number_format($order->paid_amount, 2) }} ج.م</td>
                                        <td>{{ number_format($order->total_amount - $order->paid_amount, 2) }} ج.م</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center text-muted">لا توجد طلبات</td>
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

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
@if($statusSummary->count() > 0)
    const ctx = document.getElementById('statusChart').getContext('2d');
    const statusChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: [
                @foreach($statusSummary as $statusData)
                    '@switch($statusData->status)
                        @case("pending") في الانتظار @break
                        @case("in_production") قيد الإنتاج @break
                        @case("ready_for_delivery") جاهز للتسليم @break
                        @case("delivered") تم التسليم @break
                        @case("cancelled") ملغي @break
                    @endswitch',
                @endforeach
            ],
            datasets: [{
                data: [
                    @foreach($statusSummary as $statusData)
                        {{ $statusData->count }},
                    @endforeach
                ],
                backgroundColor: [
                    '#ffc107', '#17a2b8', '#007bff', '#28a745', '#dc3545'
                ]
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom'
                }
            }
        }
    });
@endif
</script>

<style>
@media print {
    .btn, .card-header .d-flex, form, .alert {
        display: none !important;
    }
    
    .card {
        border: none !important;
        box-shadow: none !important;
    }
    
    .table {
        font-size: 12px;
    }
    
    canvas {
        display: none !important;
    }
}
</style>
@endsection
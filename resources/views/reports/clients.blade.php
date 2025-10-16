@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>تقرير العملاء</h4>
                    <div class="d-flex gap-2">
                        <button onclick="window.print()" class="btn btn-secondary">
                            <i class="fas fa-print"></i> طباعة
                        </button>
                        <a href="{{ route('dashboard') }}" class="btn btn-primary">العودة للوحة التحكم</a>
                    </div>
                </div>

                <div class="card-body">
                    <!-- Filter Form -->
                    <form method="GET" action="{{ route('reports.clients') }}" class="mb-4">
                        <div class="row">
                            <div class="col-md-4">
                                <label for="date_from" class="form-label">من تاريخ</label>
                                <input type="date" class="form-control" id="date_from" name="date_from" 
                                       value="{{ $dateFrom }}">
                            </div>
                            <div class="col-md-4">
                                <label for="date_to" class="form-label">إلى تاريخ</label>
                                <input type="date" class="form-control" id="date_to" name="date_to" 
                                       value="{{ $dateTo }}">
                            </div>
                            <div class="col-md-4 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary me-2">تطبيق الفلتر</button>
                                <a href="{{ route('reports.clients') }}" class="btn btn-outline-secondary">إعادة تعيين</a>
                            </div>
                        </div>
                    </form>

                    @if($dateFrom || $dateTo)
                        <div class="alert alert-info">
                            <strong>فترة التقرير:</strong>
                            @if($dateFrom && $dateTo)
                                من {{ \Carbon\Carbon::parse($dateFrom)->format('d/m/Y') }} إلى {{ \Carbon\Carbon::parse($dateTo)->format('d/m/Y') }}
                            @elseif($dateFrom)
                                من {{ \Carbon\Carbon::parse($dateFrom)->format('d/m/Y') }}
                            @elseif($dateTo)
                                حتى {{ \Carbon\Carbon::parse($dateTo)->format('d/m/Y') }}
                            @endif
                        </div>
                    @endif

                    <!-- Summary Cards -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="card bg-primary text-white">
                                <div class="card-body">
                                    <h5 class="card-title">إجمالي العملاء</h5>
                                    <h3>{{ $summary['total_clients'] }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-success text-white">
                                <div class="card-body">
                                    <h5 class="card-title">قيمة العقود</h5>
                                    <h3>{{ number_format($summary['total_contracts_value'], 2) }} ج.م</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-info text-white">
                                <div class="card-body">
                                    <h5 class="card-title">المبلغ المدفوع</h5>
                                    <h3>{{ number_format($summary['total_paid'], 2) }} ج.م</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-warning text-white">
                                <div class="card-body">
                                    <h5 class="card-title">المبلغ المتبقي</h5>
                                    <h3>{{ number_format($summary['total_outstanding'], 2) }} ج.م</h3>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Clients Table -->
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>اسم العميل</th>
                                    <th>نوع العميل</th>
                                    <th>الهاتف</th>
                                    <th>عدد الطلبات</th>
                                    <th>قيمة العقود</th>
                                    <th>المبلغ المدفوع</th>
                                    <th>المبلغ المتبقي</th>
                                    <th>نسبة السداد</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($clients as $clientData)
                                    @php
                                        $client = $clientData['client'];
                                        $paymentPercentage = $clientData['total_contracts'] > 0 
                                            ? ($clientData['paid_amount'] / $clientData['total_contracts']) * 100 
                                            : 0;
                                    @endphp
                                    <tr>
                                        <td>
                                            <a href="{{ route('clients.show', $client->id) }}" class="text-decoration-none">
                                                {{ $client->name }}
                                            </a>
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary">
                                                {{ $client->client_type == 'individual' ? 'فرد' : 'شركة' }}
                                            </span>
                                        </td>
                                        <td>{{ $client->phone ?? '-' }}</td>
                                        <td>{{ $clientData['orders_count'] }}</td>
                                        <td>{{ number_format($clientData['total_contracts'], 2) }} ج.م</td>
                                        <td>{{ number_format($clientData['paid_amount'], 2) }} ج.م</td>
                                        <td>{{ number_format($clientData['outstanding_amount'], 2) }} ج.م</td>
                                        <td>
                                            <div class="progress" style="height: 20px;">
                                                <div class="progress-bar 
                                                    @if($paymentPercentage >= 100) bg-success
                                                    @elseif($paymentPercentage >= 50) bg-warning
                                                    @else bg-danger
                                                    @endif" 
                                                    role="progressbar" 
                                                    style="width: {{ min($paymentPercentage, 100) }}%">
                                                    {{ number_format($paymentPercentage, 1) }}%
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center text-muted">لا توجد بيانات عملاء</td>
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
    .btn, .card-header .d-flex, form {
        display: none !important;
    }
    
    .card {
        border: none !important;
        box-shadow: none !important;
    }
    
    .table {
        font-size: 12px;
    }
    
    .progress {
        background-color: #e9ecef !important;
        -webkit-print-color-adjust: exact;
    }
}
</style>
@endsection
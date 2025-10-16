@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>تقرير الدفعات التفصيلي</h4>
                    <div class="d-flex gap-2">
                        <button onclick="window.print()" class="btn btn-secondary">
                            <i class="fas fa-print"></i> طباعة
                        </button>
                        <a href="{{ route('dashboard') }}" class="btn btn-primary">العودة للوحة التحكم</a>
                    </div>
                </div>

                <div class="card-body">
                    <!-- Filter Form -->
                    <form method="GET" action="{{ route('reports.payments') }}" class="mb-4">
                        <div class="row">
                            <div class="col-md-2">
                                <label for="date_from" class="form-label">من تاريخ</label>
                                <input type="date" class="form-control" id="date_from" name="date_from"
                                       value="{{ $dateFrom }}">
                            </div>
                            <div class="col-md-2">
                                <label for="date_to" class="form-label">إلى تاريخ</label>
                                <input type="date" class="form-control" id="date_to" name="date_to"
                                       value="{{ $dateTo }}">
                            </div>
                            <div class="col-md-2">
                                <label for="payment_method" class="form-label">طريقة الدفع</label>
                                <select class="form-select" id="payment_method" name="payment_method">
                                    <option value="">جميع الطرق</option>
                                    <option value="cash" {{ $paymentMethod == 'cash' ? 'selected' : '' }}>نقدي</option>
                                    <option value="bank_transfer" {{ $paymentMethod == 'bank_transfer' ? 'selected' : '' }}>تحويل بنكي</option>
                                    <option value="check" {{ $paymentMethod == 'check' ? 'selected' : '' }}>شيك</option>
                                    <option value="credit_card" {{ $paymentMethod == 'credit_card' ? 'selected' : '' }}>بطاقة ائتمان</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label for="client_id" class="form-label">العميل</label>
                                <select class="form-select" id="client_id" name="client_id">
                                    <option value="">جميع العملاء</option>
                                    @foreach($clients as $client)
                                    <option value="{{ $client->id }}" {{ $clientId == $client->id ? 'selected' : '' }}>
                                        {{ $client->name }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label for="min_amount" class="form-label">أقل مبلغ</label>
                                <input type="number" class="form-control" id="min_amount" name="min_amount"
                                       value="{{ $minAmount }}" step="0.01">
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary me-2">تطبيق الفلتر</button>
                                <a href="{{ route('reports.payments') }}" class="btn btn-outline-secondary">إعادة تعيين</a>
                            </div>
                        </div>
                    </form>

                    <!-- Summary Cards -->
                    <div class="row mb-4">
                        <div class="col-md-2">
                            <div class="card bg-success text-white">
                                <div class="card-body text-center">
                                    <h6 class="card-title">إجمالي الدفعات</h6>
                                    <h4>{{ number_format($summary['total_amount'], 2) }} ج.م</h4>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="card bg-info text-white">
                                <div class="card-body text-center">
                                    <h6 class="card-title">عدد الدفعات</h6>
                                    <h4>{{ $summary['total_payments'] }}</h4>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="card bg-warning text-white">
                                <div class="card-body text-center">
                                    <h6 class="card-title">متوسط الدفعة</h6>
                                    <h4>{{ number_format($summary['average_payment'], 2) }} ج.م</h4>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="card bg-primary text-white">
                                <div class="card-body text-center">
                                    <h6 class="card-title">عدد الطلبات</h6>
                                    <h4>{{ $summary['unique_orders'] }}</h4>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="card bg-secondary text-white">
                                <div class="card-body text-center">
                                    <h6 class="card-title">عدد العملاء</h6>
                                    <h4>{{ $summary['unique_clients'] }}</h4>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="card bg-dark text-white">
                                <div class="card-body text-center">
                                    <h6 class="card-title">أكبر دفعة</h6>
                                    <h4>{{ number_format($summary['max_payment'], 2) }} ج.م</h4>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Payment Methods Chart -->
                    @if(count($paymentsByMethod) > 0)
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5>الدفعات حسب طريقة الدفع</h5>
                                </div>
                                <div class="card-body">
                                    <canvas id="paymentMethodChart" height="200"></canvas>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card">
                                <div class="card-header">
                                    <h5>الدفعات الشهرية</h5>
                                </div>
                                <div class="card-body">
                                    <canvas id="monthlyPaymentsChart" height="200"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Payments Table -->
                    @if(count($payments) > 0)
                    <div class="table-responsive">
                        <table class="table table-striped" id="paymentsTable">
                            <thead>
                                <tr>
                                    <th>رقم الدفعة</th>
                                    <th>رقم الطلب</th>
                                    <th>العميل</th>
                                    <th>المبلغ</th>
                                    <th>طريقة الدفع</th>
                                    <th>تاريخ الدفع</th>
                                    <th>الملاحظات</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($payments as $payment)
                                <tr>
                                    <td>#{{ $payment->id }}</td>
                                    <td>
                                        <a href="{{ route('orders.show', $payment->order_id) }}" class="text-decoration-none">
                                            #{{ $payment->order->order_number }}
                                        </a>
                                    </td>
                                    <td>{{ $payment->order->client->name }}</td>
                                    <td>
                                        <span class="badge bg-success">
                                            {{ number_format($payment->amount, 2) }} ج.م
                                        </span>
                                    </td>
                                    <td>
                                        @switch($payment->payment_method)
                                            @case('cash')
                                                <span class="badge bg-success">نقدي</span>
                                                @break
                                            @case('bank_transfer')
                                                <span class="badge bg-primary">تحويل بنكي</span>
                                                @break
                                            @case('check')
                                                <span class="badge bg-warning">شيك</span>
                                                @break
                                            @case('credit_card')
                                                <span class="badge bg-info">بطاقة ائتمان</span>
                                                @break
                                            @default
                                                <span class="badge bg-secondary">{{ $payment->payment_method }}</span>
                                        @endswitch
                                    </td>
                                    <td>{{ $payment->payment_date->format('Y-m-d') }}</td>
                                    <td>{{ $payment->notes ?? '-' }}</td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('payments.show', $payment->id) }}"
                                               class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('payments.edit', $payment->id) }}"
                                               class="btn btn-sm btn-outline-warning">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-center">
                        {{ $payments->appends(request()->query())->links() }}
                    </div>
                    @else
                    <div class="alert alert-info text-center">
                        <i class="fas fa-info-circle"></i>
                        لا توجد دفعات تطابق المعايير المحددة
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
@if(count($paymentsByMethod) > 0)
// Payment Methods Chart
const methodCtx = document.getElementById('paymentMethodChart').getContext('2d');
const paymentMethodChart = new Chart(methodCtx, {
    type: 'doughnut',
    data: {
        labels: {!! json_encode(array_keys($paymentsByMethod)) !!},
        datasets: [{
            data: {!! json_encode(array_values($paymentsByMethod)) !!},
            backgroundColor: [
                'rgba(40, 167, 69, 0.8)',
                'rgba(0, 123, 255, 0.8)',
                'rgba(255, 193, 7, 0.8)',
                'rgba(23, 162, 184, 0.8)',
                'rgba(108, 117, 125, 0.8)'
            ]
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'bottom'
            },
            tooltip: {
                callbacks: {
                    label: function(context) {
                        return context.parsed.toLocaleString() + ' ج.م';
                    }
                }
            }
        }
    }
});

// Monthly Payments Chart
const monthlyCtx = document.getElementById('monthlyPaymentsChart').getContext('2d');
const monthlyPaymentsChart = new Chart(monthlyCtx, {
    type: 'line',
    data: {
        labels: {!! json_encode(array_keys($monthlyPayments)) !!},
        datasets: [{
            label: 'الدفعات الشهرية (ج.م)',
            data: {!! json_encode(array_values($monthlyPayments)) !!},
            borderColor: 'rgba(54, 162, 235, 1)',
            backgroundColor: 'rgba(54, 162, 235, 0.1)',
            tension: 0.4,
            fill: true
        }]
    },
    options: {
        responsive: true,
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
        plugins: {
            tooltip: {
                callbacks: {
                    label: function(context) {
                        return context.parsed.y.toLocaleString() + ' ج.م';
                    }
                }
            }
        }
    }
});
@endif

// Initialize DataTable
$(document).ready(function() {
    $('#paymentsTable').DataTable({
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.10.25/i18n/Arabic.json"
        },
        "order": [[ 5, "desc" ]], // Sort by payment date descending
        "pageLength": 25,
        "responsive": true
    });
});
</script>
@endpush
@endsection

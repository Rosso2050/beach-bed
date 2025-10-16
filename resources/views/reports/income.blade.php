@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>تقرير الإيرادات</h4>
                    <div class="d-flex gap-2">
                        <button onclick="window.print()" class="btn btn-secondary">
                            <i class="fas fa-print"></i> طباعة
                        </button>
                        <a href="{{ route('dashboard') }}" class="btn btn-primary">العودة للوحة التحكم</a>
                    </div>
                </div>

                <div class="card-body">
                    <!-- Filter Form -->
                    <form method="GET" action="{{ route('reports.income') }}" class="mb-4">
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
                                <label for="group_by" class="form-label">تجميع حسب</label>
                                <select class="form-select" id="group_by" name="group_by">
                                    <option value="month" {{ $groupBy == 'month' ? 'selected' : '' }}>شهر</option>
                                    <option value="week" {{ $groupBy == 'week' ? 'selected' : '' }}>أسبوع</option>
                                    <option value="day" {{ $groupBy == 'day' ? 'selected' : '' }}>يوم</option>
                                </select>
                            </div>
                            <div class="col-md-3 d-flex align-items-end">
                                <button type="submit" class="btn btn-primary me-2">تطبيق الفلتر</button>
                                <a href="{{ route('reports.income') }}" class="btn btn-outline-secondary">إعادة تعيين</a>
                            </div>
                        </div>
                    </form>

                    <!-- Summary Cards -->
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="card bg-success text-white">
                                <div class="card-body">
                                    <h5 class="card-title">إجمالي الإيرادات</h5>
                                    <h3>{{ number_format($summary['total_income'], 2) }} ج.م</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-info text-white">
                                <div class="card-body">
                                    <h5 class="card-title">عدد الدفعات</h5>
                                    <h3>{{ $summary['total_payments'] }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-warning text-white">
                                <div class="card-body">
                                    <h5 class="card-title">متوسط الدفعة</h5>
                                    <h3>{{ number_format($summary['average_payment'], 2) }} ج.م</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-primary text-white">
                                <div class="card-body">
                                    <h5 class="card-title">عدد العملاء</h5>
                                    <h3>{{ $summary['unique_clients'] }}</h3>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Grouped Income Chart -->
                    @if(count($groupedPayments) > 0)
                    <div class="row mb-4">
                        <div class="col-12">
                            <div class="card">
                                <div class="card-header">
                                    <h5>الإيرادات حسب الفترة</h5>
                                </div>
                                <div class="card-body">
                                    <canvas id="incomeChart" height="100"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Grouped Payments Table -->
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>الفترة</th>
                                    <th>عدد الدفعات</th>
                                    <th>إجمالي المبلغ</th>
                                    <th>متوسط الدفعة</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($groupedPayments as $period => $data)
                                <tr>
                                    <td>{{ $period }}</td>
                                    <td>{{ $data['payments_count'] }}</td>
                                    <td>{{ number_format($data['total_amount'], 2) }} ج.م</td>
                                    <td>{{ number_format($data['total_amount'] / $data['payments_count'], 2) }} ج.م</td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-primary"
                                                onclick="toggleDetails('{{ $period }}')">
                                            عرض التفاصيل
                                        </button>
                                    </td>
                                </tr>
                                <tr id="details-{{ $period }}" style="display: none;">
                                    <td colspan="5">
                                        <div class="table-responsive">
                                            <table class="table table-sm">
                                                <thead>
                                                    <tr>
                                                        <th>رقم الطلب</th>
                                                        <th>العميل</th>
                                                        <th>المبلغ</th>
                                                        <th>تاريخ الدفع</th>
                                                        <th>طريقة الدفع</th>
                                                        <th>الملاحظات</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    @foreach($data['payments'] as $payment)
                                                    <tr>
                                                        <td>
                                                            <a href="{{ route('orders.show', $payment->order_id) }}">
                                                                #{{ $payment->order->order_number }}
                                                            </a>
                                                        </td>
                                                        <td>{{ $payment->order->client->name }}</td>
                                                        <td>{{ number_format($payment->amount, 2) }} ج.م</td>
                                                        <td>{{ $payment->payment_date->format('Y-m-d') }}</td>
                                                        <td>{{ $payment->payment_method }}</td>
                                                        <td>{{ $payment->notes ?? '-' }}</td>
                                                    </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @else
                    <div class="alert alert-info text-center">
                        <i class="fas fa-info-circle"></i>
                        لا توجد دفعات في الفترة المحددة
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
function toggleDetails(period) {
    const detailsRow = document.getElementById('details-' + period);
    if (detailsRow.style.display === 'none') {
        detailsRow.style.display = 'table-row';
    } else {
        detailsRow.style.display = 'none';
    }
}

@if(count($groupedPayments) > 0)
// Income Chart
const ctx = document.getElementById('incomeChart').getContext('2d');
const incomeChart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: {!! json_encode(array_keys($groupedPayments)) !!},
        datasets: [{
            label: 'الإيرادات (ج.م)',
            data: {!! json_encode(array_column($groupedPayments, 'total_amount')) !!},
            backgroundColor: 'rgba(54, 162, 235, 0.2)',
            borderColor: 'rgba(54, 162, 235, 1)',
            borderWidth: 1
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
</script>
@endpush
@endsection

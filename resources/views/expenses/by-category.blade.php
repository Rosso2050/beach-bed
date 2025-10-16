@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>المصروفات حسب الفئة</h4>
                    <div>
                        <a href="{{ route('expenses.index') }}" class="btn btn-secondary">العودة للمصروفات</a>
                        <button onclick="window.print()" class="btn btn-primary">طباعة</button>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <form method="GET" class="form-inline">
                                <div class="form-group mr-3">
                                    <label for="start_date" class="mr-2">من تاريخ:</label>
                                    <input type="date" name="start_date" id="start_date" class="form-control" value="{{ request('start_date') }}">
                                </div>
                                <div class="form-group mr-3">
                                    <label for="end_date" class="mr-2">إلى تاريخ:</label>
                                    <input type="date" name="end_date" id="end_date" class="form-control" value="{{ request('end_date') }}">
                                </div>
                                <button type="submit" class="btn btn-primary">تصفية</button>
                                <a href="{{ route('expenses.by-category') }}" class="btn btn-secondary ml-2">إعادة تعيين</a>
                            </form>
                        </div>
                    </div>

                    @if(isset($dateRange))
                        <div class="alert alert-info">
                            <strong>الفترة:</strong> {{ $dateRange }}
                        </div>
                    @endif

                    <div class="row mb-4">
                        @php
                            $totalAmount = collect($expensesByCategory)->sum('total_amount');
                        @endphp
                        <div class="col-md-6">
                            <div class="card bg-primary text-white">
                                <div class="card-body">
                                    <h5>إجمالي المصروفات</h5>
                                    <h3>{{ number_format($totalAmount, 2) }} ج.م</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card bg-info text-white">
                                <div class="card-body">
                                    <h5>عدد الفئات</h5>
                                    <h3>{{ count($expensesByCategory) }}</h3>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>الفئة</th>
                                    <th>عدد المصروفات</th>
                                    <th>إجمالي المبلغ</th>
                                    <th>النسبة المئوية</th>
                                    <th>متوسط المصروف</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($expensesByCategory as $category)
                                    @php
                                        $percentage = $totalAmount > 0 ? ($category['total_amount'] / $totalAmount) * 100 : 0;
                                        $average = $category['count'] > 0 ? $category['total_amount'] / $category['count'] : 0;
                                    @endphp
                                    <tr>
                                        <td>
                                            <strong>{{ $category['category'] ?: 'غير محدد' }}</strong>
                                        </td>
                                        <td>{{ $category['count'] }}</td>
                                        <td>{{ number_format($category['total_amount'], 2) }} ج.م</td>
                                        <td>
                                            <div class="progress" style="height: 20px;">
                                                <div class="progress-bar" role="progressbar" style="width: {{ $percentage }}%">
                                                    {{ number_format($percentage, 1) }}%
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ number_format($average, 2) }} ج.م</td>
                                        <td>
                                            <a href="{{ route('expenses.index', ['category' => $category['category']]) }}" class="btn btn-sm btn-info">عرض التفاصيل</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">لا توجد مصروفات في هذه الفترة</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if(count($expensesByCategory) > 0)
                        <div class="row mt-4">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h5>الرسم البياني للمصروفات حسب الفئة</h5>
                                    </div>
                                    <div class="card-body">
                                        <canvas id="expensesChart" width="400" height="200"></canvas>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
@media print {
    .btn, .card-header .btn, .form-inline {
        display: none !important;
    }
}
</style>

@if(count($expensesByCategory) > 0)
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const ctx = document.getElementById('expensesChart').getContext('2d');
    const data = {
        labels: [
            @foreach($expensesByCategory as $category)
                '{{ $category["category"] ?: "غير محدد" }}',
            @endforeach
        ],
        datasets: [{
            label: 'المبلغ (ج.م)',
            data: [
                @foreach($expensesByCategory as $category)
                    {{ $category['total_amount'] }},
                @endforeach
            ],
            backgroundColor: [
                '#FF6384',
                '#36A2EB',
                '#FFCE56',
                '#4BC0C0',
                '#9966FF',
                '#FF9F40',
                '#FF6384',
                '#C9CBCF'
            ]
        }]
    };

    new Chart(ctx, {
        type: 'doughnut',
        data: data,
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom',
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.label + ': ' + context.parsed.toLocaleString() + ' ج.م';
                        }
                    }
                }
            }
        }
    });
});
</script>
@endif
@endsection
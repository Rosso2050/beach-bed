@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>تقرير الأموال المحجوزة للعمال</h4>
                    <div>
                        <button onclick="window.print()" class="btn btn-outline-primary">
                            <i class="fas fa-print me-1"></i>
                            طباعة
                        </button>
                        <a href="{{ route('worker-hours.index') }}" class="btn btn-secondary">ساعات العمل</a>
                    </div>
                </div>

                <div class="card-body">
                    <!-- Filters -->
                    <form method="GET" class="mb-4 no-print">
                        <div class="row">
                            <div class="col-md-3">
                                <label for="month" class="form-label">الشهر</label>
                                <select name="month" id="month" class="form-select">
                                    @for($i = 1; $i <= 12; $i++)
                                        <option value="{{ $i }}" {{ $month == $i ? 'selected' : '' }}>
                                            {{ \Carbon\Carbon::create()->month($i)->locale('ar')->monthName }}
                                        </option>
                                    @endfor
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="year" class="form-label">السنة</label>
                                <select name="year" id="year" class="form-select">
                                    @for($i = now()->year - 2; $i <= now()->year + 1; $i++)
                                        <option value="{{ $i }}" {{ $year == $i ? 'selected' : '' }}>{{ $i }}</option>
                                    @endfor
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="worker_id" class="form-label">العامل</label>
                                <select name="worker_id" id="worker_id" class="form-select">
                                    <option value="">جميع العمال</option>
                                    @foreach($allWorkers as $worker)
                                        <option value="{{ $worker->id }}" {{ $workerId == $worker->id ? 'selected' : '' }}>
                                            {{ $worker->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3 d-flex align-items-end">
                                <button type="submit" class="btn btn-outline-primary me-2">فلترة</button>
                                <a href="{{ route('reports.worker-hours') }}" class="btn btn-outline-secondary">إعادة تعيين</a>
                            </div>
                        </div>
                    </form>

                    <!-- Report Header -->
                    <div class="text-center mb-4">
                        <h3>تقرير الأموال المحجوزة للعمال</h3>
                        <h5 class="text-muted">
                            {{ \Carbon\Carbon::create()->month($month)->locale('ar')->monthName }} {{ $year }}
                        </h5>
                        <small class="text-muted">تاريخ التقرير: {{ now()->format('Y-m-d H:i') }}</small>
                    </div>

                    <!-- Workers Summary -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead class="table-dark">
                                <tr>
                                    <th width="5%">#</th>
                                    <th width="20%">اسم العامل</th>
                                    <th width="15%">نوع الوظيفة</th>
                                    <th width="10%">المعدل/ساعة</th>
                                    <th width="10%">إجمالي الساعات</th>
                                    <th width="15%">إجمالي المبلغ المستحق</th>
                                    <th width="15%">الأموال المحجوزة</th>
                                    <th width="10%">الحالة</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $totalHours = 0;
                                    $totalAmount = 0;
                                    $totalReserved = 0;
                                @endphp
                                
                                @forelse($workers as $index => $worker)
                                    @php
                                        $monthlyHours = $worker->getMonthlyTrackedHours($month, $year);
                                        $monthlyAmount = $worker->getMonthlyTrackedAmount($month, $year);
                                        $reservedFunds = $worker->getReservedFunds($month, $year);
                                        
                                        $totalHours += $monthlyHours;
                                        $totalAmount += $monthlyAmount;
                                        $totalReserved += $reservedFunds;
                                    @endphp
                                    
                                    <tr>
                                        <td>{{ $index + 1 }}</td>
                                        <td>
                                            <strong>{{ $worker->name }}</strong>
                                            @if($worker->phone)
                                                <br><small class="text-muted">{{ $worker->phone }}</small>
                                            @endif
                                        </td>
                                        <td>{{ $worker->job_type_name }}</td>
                                        <td>{{ number_format($worker->hourly_rate, 2) }} ج.م</td>
                                        <td>
                                            <span class="badge bg-info">{{ number_format($monthlyHours, 2) }}</span>
                                        </td>
                                        <td>
                                            <span class="badge bg-success">{{ number_format($monthlyAmount, 2) }} ج.م</span>
                                        </td>
                                        <td>
                                            <span class="badge bg-warning text-dark">{{ number_format($reservedFunds, 2) }} ج.م</span>
                                        </td>
                                        <td>
                                            @if($monthlyHours > 0)
                                                <span class="badge bg-success">نشط</span>
                                            @else
                                                <span class="badge bg-secondary">غير نشط</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center">لا توجد بيانات للعمال في هذه الفترة</td>
                                    </tr>
                                @endforelse
                            </tbody>
                            
                            @if($workers->count() > 0)
                                <tfoot class="table-dark">
                                    <tr>
                                        <th colspan="4">الإجمالي</th>
                                        <th>{{ number_format($totalHours, 2) }}</th>
                                        <th>{{ number_format($totalAmount, 2) }} ج.م</th>
                                        <th>{{ number_format($totalReserved, 2) }} ج.م</th>
                                        <th>{{ $workers->count() }} عامل</th>
                                    </tr>
                                </tfoot>
                            @endif
                        </table>
                    </div>

                    <!-- Detailed Breakdown -->
                    @if($workers->count() > 0)
                        <div class="row mt-4">
                            <div class="col-md-12">
                                <h5>تفصيل الأموال المحجوزة</h5>
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="card bg-primary text-white">
                                            <div class="card-body text-center">
                                                <h6>إجمالي الساعات</h6>
                                                <h4>{{ number_format($totalHours, 2) }}</h4>
                                                <small>ساعة عمل</small>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="card bg-success text-white">
                                            <div class="card-body text-center">
                                                <h6>إجمالي المستحقات</h6>
                                                <h4>{{ number_format($totalAmount, 2) }}</h4>
                                                <small>جنيه مصري</small>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="card bg-warning text-dark">
                                            <div class="card-body text-center">
                                                <h6>الأموال المحجوزة</h6>
                                                <h4>{{ number_format($totalReserved, 2) }}</h4>
                                                <small>جنيه مصري</small>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="card bg-info text-white">
                                            <div class="card-body text-center">
                                                <h6>متوسط الساعات</h6>
                                                <h4>{{ $workers->count() > 0 ? number_format($totalHours / $workers->count(), 2) : 0 }}</h4>
                                                <small>ساعة/عامل</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Notes -->
                        <div class="alert alert-info mt-4">
                            <h6><i class="fas fa-info-circle me-2"></i>ملاحظات هامة:</h6>
                            <ul class="mb-0">
                                <li>الأموال المحجوزة تمثل 80% من إجمالي المستحقات</li>
                                <li>يتم احتساب الأموال المحجوزة بناءً على ساعات العمل المسجلة فقط</li>
                                <li>العمال غير النشطين (بدون ساعات عمل) لا يظهرون في الحسابات</li>
                                <li>يمكن تصدير هذا التقرير للمحاسبة والمراجعة</li>
                            </ul>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
@media print {
    .no-print {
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
    
    .btn {
        display: none !important;
    }
    
    body {
        font-size: 12px;
    }
    
    .table {
        font-size: 11px;
    }
}
</style>
@endsection
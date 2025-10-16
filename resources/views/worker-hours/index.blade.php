@extends('layouts.app')

@section('title', 'ساعات العمال - نظام إدارة الشركة')

@section('page-header')
    <div class="page-title">
        <h1><i class="fas fa-clock"></i> تتبع ساعات العمال</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" style="color: rgba(255,255,255,0.8);">الرئيسية</a></li>
                <li class="breadcrumb-item active" aria-current="page">ساعات العمال</li>
            </ol>
        </nav>
    </div>
@endsection

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>تتبع ساعات العمال</h4>
                    <div>
                        <a href="{{ route('worker-hours.bulk-create') }}" class="btn btn-success me-2">تسجيل جماعي</a>
                        <a href="{{ route('worker-hours.create') }}" class="btn btn-primary">إضافة ساعات عمل</a>
                    </div>
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif

                    <!-- Filters -->
                    <form method="GET" class="mb-4">
                        <div class="row">
                            <div class="col-md-3">
                                <label for="month" class="form-label">الشهر</label>
                                <select name="month" id="month" class="form-select">
                                    @for($i = 1; $i <= 12; $i++)
                                        <option value="{{ $i }}" {{ $month == $i ? 'selected' : '' }}>
                                            {{ \Carbon\Carbon::create()->month($i)->translatedFormat('F') }}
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
                            <div class="col-md-4">
                                <label for="worker_id" class="form-label">العامل</label>
                                <select name="worker_id" id="worker_id" class="form-select">
                                    <option value="">جميع العمال</option>
                                    @foreach($workers as $worker)
                                        <option value="{{ $worker->id }}" {{ $workerId == $worker->id ? 'selected' : '' }}>
                                            {{ $worker->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <button type="submit" class="btn btn-outline-primary me-2">فلترة</button>
                                <a href="{{ route('worker-hours.index') }}" class="btn btn-outline-secondary">إعادة تعيين</a>
                            </div>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>التاريخ</th>
                                    <th>العامل</th>
                                    <th>وقت البداية</th>
                                    <th>وقت النهاية</th>
                                    <th>ساعات العمل</th>
                                    <th>المعدل/ساعة</th>
                                    <th>المبلغ الإجمالي</th>
                                    <th>الحالة</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($workerHours as $workerHour)
                                    <tr>
                                        <td>{{ $workerHour->work_date->format('d/m/Y') }}</td>
                                        <td>{{ $workerHour->worker->name }}</td>
                                        <td>{{ $workerHour->start_time ? $workerHour->start_time->format('H:i') : '-' }}</td>
                                        <td>{{ $workerHour->end_time ? $workerHour->end_time->format('H:i') : '-' }}</td>
                                        <td>{{ number_format($workerHour->hours_worked, 2) }}</td>
                                        <td>{{ number_format($workerHour->hourly_rate ?? $workerHour->worker->hourly_rate, 2) }} ج.م</td>
                                        <td>{{ number_format($workerHour->total_amount, 2) }} ج.م</td>
                                        <td>
                                            @switch($workerHour->status)
                                                @case('present')
                                                    <span class="badge bg-success">حاضر</span>
                                                    @break
                                                @case('absent')
                                                    <span class="badge bg-danger">غائب</span>
                                                    @break
                                                @case('partial')
                                                    <span class="badge bg-warning">حضور جزئي</span>
                                                    @break
                                            @endswitch
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('worker-hours.show', $workerHour) }}" class="btn btn-sm btn-info">عرض</a>
                                                <a href="{{ route('worker-hours.edit', $workerHour) }}" class="btn btn-sm btn-warning">تعديل</a>
                                                <form action="{{ route('worker-hours.destroy', $workerHour) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('هل أنت متأكد من الحذف؟')">حذف</button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center">لا توجد سجلات ساعات عمل</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="d-flex justify-content-center mt-4">
                        {{ $workerHours->appends(request()->query())->links() }}
                    </div>

                    <!-- Summary -->
                    @if($workerHours->count() > 0)
                        <div class="row mt-4">
                            <div class="col-md-12">
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <h6 class="card-title">ملخص الشهر</h6>
                                        <div class="row">
                                            <div class="col-md-3">
                                                <strong>إجمالي الساعات:</strong> {{ number_format($workerHours->sum('hours_worked'), 2) }}
                                            </div>
                                            <div class="col-md-3">
                                                <strong>إجمالي المبلغ:</strong> {{ number_format($workerHours->sum('total_amount'), 2) }} ج.م
                                            </div>
                                            <div class="col-md-3">
                                                <strong>عدد أيام العمل:</strong> {{ $workerHours->where('status', '!=', 'absent')->count() }}
                                            </div>
                                            <div class="col-md-3">
                                                <strong>عدد أيام الغياب:</strong> {{ $workerHours->where('status', 'absent')->count() }}
                                            </div>
                                        </div>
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
@endsection
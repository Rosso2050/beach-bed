@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>تفاصيل ساعات العمل</h4>
                    <div>
                        <a href="{{ route('worker-hours.edit', $workerHour) }}" class="btn btn-warning">تعديل</a>
                        <a href="{{ route('worker-hours.index') }}" class="btn btn-secondary">العودة للقائمة</a>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h5 class="text-primary">معلومات العامل</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>الاسم:</strong></td>
                                    <td>{{ $workerHour->worker->name }}</td>
                                </tr>
                                <tr>
                                    <td><strong>نوع الوظيفة:</strong></td>
                                    <td>{{ $workerHour->worker->job_type_name }}</td>
                                </tr>
                                <tr>
                                    <td><strong>رقم الهاتف:</strong></td>
                                    <td>{{ $workerHour->worker->phone ?? 'غير محدد' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>المعدل الافتراضي:</strong></td>
                                    <td>{{ number_format($workerHour->worker->hourly_rate, 2) }} ج.م/ساعة</td>
                                </tr>
                            </table>
                        </div>

                        <div class="col-md-6">
                            <h5 class="text-primary">تفاصيل العمل</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>تاريخ العمل:</strong></td>
                                    <td>{{ $workerHour->work_date->format('Y-m-d') }}</td>
                                </tr>
                                <tr>
                                    <td><strong>اليوم:</strong></td>
                                    <td>{{ $workerHour->work_date->locale('ar')->dayName }}</td>
                                </tr>
                                <tr>
                                    <td><strong>الحالة:</strong></td>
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
                                </tr>
                            </table>
                        </div>
                    </div>

                    <hr>

                    @if($workerHour->status !== 'absent')
                        <div class="row">
                            <div class="col-md-12">
                                <h5 class="text-primary">تفاصيل الوقت والأجر</h5>
                                <div class="row">
                                    <div class="col-md-3">
                                        <div class="card bg-light">
                                            <div class="card-body text-center">
                                                <h6 class="card-title">وقت البداية</h6>
                                                <h4 class="text-primary">
                                                    {{ $workerHour->start_time ? $workerHour->start_time->format('H:i') : 'غير محدد' }}
                                                </h4>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="card bg-light">
                                            <div class="card-body text-center">
                                                <h6 class="card-title">وقت النهاية</h6>
                                                <h4 class="text-primary">
                                                    {{ $workerHour->end_time ? $workerHour->end_time->format('H:i') : 'غير محدد' }}
                                                </h4>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="card bg-light">
                                            <div class="card-body text-center">
                                                <h6 class="card-title">ساعات العمل</h6>
                                                <h4 class="text-success">
                                                    {{ $workerHour->hours_worked ?? 0 }} ساعة
                                                </h4>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-md-3">
                                        <div class="card bg-light">
                                            <div class="card-body text-center">
                                                <h6 class="card-title">المعدل المطبق</h6>
                                                <h4 class="text-info">
                                                    {{ number_format($workerHour->hourly_rate ?? $workerHour->worker->hourly_rate, 2) }} ج.م
                                                </h4>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="card bg-success text-white">
                                    <div class="card-body text-center">
                                        <h5 class="card-title">إجمالي المبلغ المستحق</h5>
                                        <h2>{{ number_format($workerHour->total_amount, 2) }} ج.م</h2>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="alert alert-info text-center">
                            <h5>العامل كان غائباً في هذا اليوم</h5>
                            <p class="mb-0">لا توجد ساعات عمل أو مبالغ مستحقة</p>
                        </div>
                    @endif

                    @if($workerHour->notes)
                        <hr>
                        <div class="row">
                            <div class="col-md-12">
                                <h5 class="text-primary">ملاحظات</h5>
                                <div class="alert alert-light">
                                    {{ $workerHour->notes }}
                                </div>
                            </div>
                        </div>
                    @endif

                    <hr>

                    <div class="row">
                        <div class="col-md-12">
                            <h6 class="text-muted">معلومات السجل</h6>
                            <small class="text-muted">
                                تم الإنشاء: {{ $workerHour->created_at->format('Y-m-d H:i:s') }}
                                @if($workerHour->updated_at != $workerHour->created_at)
                                    | آخر تحديث: {{ $workerHour->updated_at->format('Y-m-d H:i:s') }}
                                @endif
                            </small>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mt-4">
                        <div>
                            <a href="{{ route('worker-hours.index') }}" class="btn btn-secondary">العودة للقائمة</a>
                            <a href="{{ route('worker-hours.index', ['worker' => $workerHour->worker_id, 'month' => $workerHour->work_date->format('Y-m')]) }}" 
                               class="btn btn-outline-info">عرض سجلات هذا العامل</a>
                        </div>
                        <div>
                            <a href="{{ route('worker-hours.edit', $workerHour) }}" class="btn btn-warning">تعديل</a>
                            <form action="{{ route('worker-hours.destroy', $workerHour) }}" method="POST" class="d-inline" 
                                  onsubmit="return confirm('هل أنت متأكد من حذف هذا السجل؟')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger">حذف</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
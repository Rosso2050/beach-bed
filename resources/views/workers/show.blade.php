@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>تفاصيل العامل: {{ $worker->name }}</h4>
                    <div>
                        <a href="{{ route('workers.edit', $worker) }}" class="btn btn-warning">تعديل</a>
                        <a href="{{ route('workers.index') }}" class="btn btn-secondary">العودة للقائمة</a>
                    </div>
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="row">
                        <div class="col-md-6">
                            <h5>المعلومات الأساسية</h5>
                            <table class="table table-bordered">
                                <tr>
                                    <th>الاسم</th>
                                    <td>{{ $worker->name }}</td>
                                </tr>
                                <tr>
                                    <th>الهاتف</th>
                                    <td>{{ $worker->phone ?? 'غير محدد' }}</td>
                                </tr>
                                <tr>
                                    <th>نوع العمل</th>
                                    <td>{{ $worker->job_type }}</td>
                                </tr>
                                <tr>
                                    <th>الأجر اليومي</th>
                                    <td>{{ number_format($worker->daily_wage, 2) }} ج.م</td>
                                </tr>
                                <tr>
                                    <th>أيام العمل</th>
                                    <td>{{ $worker->working_days }}</td>
                                </tr>
                                <tr>
                                    <th>تاريخ التوظيف</th>
                                    <td>{{ $worker->hire_date->format('Y-m-d') }}</td>
                                </tr>
                                <tr>
                                    <th>الحالة</th>
                                    <td>
                                        <span class="badge badge-{{ $worker->is_active ? 'success' : 'danger' }}">
                                            {{ $worker->is_active ? 'نشط' : 'غير نشط' }}
                                        </span>
                                    </td>
                                </tr>
                                @if($worker->notes)
                                <tr>
                                    <th>ملاحظات</th>
                                    <td>{{ $worker->notes }}</td>
                                </tr>
                                @endif
                            </table>
                        </div>

                        <div class="col-md-6">
                            <h5>المصروفات الأخيرة</h5>
                            @if($worker->expenses->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-sm">
                                        <thead>
                                            <tr>
                                                <th>التاريخ</th>
                                                <th>المبلغ</th>
                                                <th>الوصف</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($worker->expenses->take(10) as $expense)
                                                <tr>
                                                    <td>{{ $expense->expense_date->format('Y-m-d') }}</td>
                                                    <td>{{ number_format($expense->amount, 2) }} ج.م</td>
                                                    <td>{{ $expense->description }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <a href="{{ route('workers.attendance', $worker) }}" class="btn btn-info btn-sm">عرض كامل الحضور</a>
                            @else
                                <p class="text-muted">لا توجد مصروفات مسجلة</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
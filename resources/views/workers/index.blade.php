@extends('layouts.app')

@section('title', 'العمال - نظام إدارة الشركة')

@section('page-header')
    <div class="page-title">
        <h1><i class="fas fa-hard-hat"></i> إدارة العمال</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" style="color: rgba(255,255,255,0.8);">الرئيسية</a></li>
                <li class="breadcrumb-item active" aria-current="page">العمال</li>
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
                    <h4>قائمة العمال</h4>
                    <a href="{{ route('workers.create') }}" class="btn btn-primary">إضافة عامل جديد</a>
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

                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>الاسم</th>
                                    <th>الهاتف</th>
                                    <th>نوع العمل</th>
                                    <th>الأجر اليومي</th>
                                    <th>أيام العمل</th>
                                    <th>تاريخ التوظيف</th>
                                    <th>الحالة</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($workers as $worker)
                                    <tr>
                                        <td>{{ $worker->name }}</td>
                                        <td>{{ $worker->phone }}</td>
                                        <td>{{ $worker->job_type }}</td>
                                        <td>{{ number_format($worker->daily_wage, 2) }} ج.م</td>
                                        <td>{{ $worker->working_days }}</td>
                                        <td>{{ $worker->hire_date->format('Y-m-d') }}</td>
                                        <td>
                                            <span class="badge badge-{{ $worker->is_active ? 'success' : 'danger' }}">
                                                {{ $worker->is_active ? 'نشط' : 'غير نشط' }}
                                            </span>
                                        </td>
                                        <td>
                                            <a href="{{ route('workers.show', $worker) }}" class="btn btn-sm btn-info">عرض</a>
                                            <a href="{{ route('workers.edit', $worker) }}" class="btn btn-sm btn-warning">تعديل</a>
                                            <a href="{{ route('worker-hours.create', ['worker_id' => $worker->id]) }}" class="btn btn-sm btn-success" title="إضافة ساعات عمل">
                                                <i class="fas fa-clock"></i> ساعات
                                            </a>
                                            <form action="{{ route('workers.destroy', $worker) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('هل أنت متأكد من حذف هذا العامل؟')">حذف</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center">لا توجد عمال</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    {{ $workers->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
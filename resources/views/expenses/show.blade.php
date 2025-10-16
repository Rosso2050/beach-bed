@extends('layouts.app')

@section('title', 'تفاصيل المصروف')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h2 class="page-title">تفاصيل المصروف</h2>
                    <div class="d-flex gap-2">
                        <a href="{{ route('expenses.edit', $expense) }}" class="btn btn-warning">
                            <i class="fas fa-edit me-1"></i>
                            تعديل
                        </a>
                        <form action="{{ route('expenses.destroy', $expense) }}" method="POST" class="d-inline" 
                              onsubmit="return confirm('هل أنت متأكد من حذف هذا المصروف؟')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-trash me-1"></i>
                                حذف
                            </button>
                        </form>
                        <a href="{{ route('expenses.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-right me-1"></i>
                            العودة للقائمة
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">معلومات المصروف</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">الفئة:</label>
                                <p class="form-control-plaintext">
                                    <span class="badge bg-primary">{{ \App\Models\Expense::CATEGORIES[$expense->category] ?? $expense->category }}</span>
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">المبلغ:</label>
                                <p class="form-control-plaintext">
                                    <span class="text-danger fw-bold">{{ number_format($expense->amount, 2) }} ريال</span>
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">تاريخ المصروف:</label>
                                <p class="form-control-plaintext">{{ $expense->expense_date->format('Y-m-d') }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">تاريخ الإنشاء:</label>
                                <p class="form-control-plaintext">{{ $expense->created_at->format('Y-m-d H:i') }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-12">
                            <div class="mb-3">
                                <label class="form-label fw-bold">الوصف:</label>
                                <p class="form-control-plaintext">{{ $expense->description }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @if($expense->order || $expense->worker)
            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">الارتباطات</h5>
                </div>
                <div class="card-body">
                    @if($expense->order)
                    <div class="row">
                        <div class="col-12">
                            <div class="mb-3">
                                <label class="form-label fw-bold">الطلب المرتبط:</label>
                                <p class="form-control-plaintext">
                                    <a href="{{ route('orders.show', $expense->order) }}" class="text-decoration-none">
                                        {{ $expense->order->order_number }} - {{ $expense->order->client->name }}
                                    </a>
                                </p>
                            </div>
                        </div>
                    </div>
                    @endif

                    @if($expense->worker)
                    <div class="row">
                        <div class="col-12">
                            <div class="mb-3">
                                <label class="form-label fw-bold">العامل المرتبط:</label>
                                <p class="form-control-plaintext">
                                    <a href="{{ route('workers.show', $expense->worker) }}" class="text-decoration-none">
                                        {{ $expense->worker->name }}
                                    </a>
                                </p>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
            @endif
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">إحصائيات سريعة</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span>إجمالي المصروفات هذا الشهر:</span>
                        <span class="fw-bold text-danger">{{ number_format($monthlyTotal ?? 0, 2) }} ريال</span>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <span>مصروفات هذه الفئة:</span>
                        <span class="fw-bold">{{ number_format($categoryTotal ?? 0, 2) }} ريال</span>
                    </div>
                    @if($expense->order)
                    <div class="d-flex justify-content-between align-items-center">
                        <span>مصروفات الطلب:</span>
                        <span class="fw-bold">{{ number_format($orderExpenses ?? 0, 2) }} ريال</span>
                    </div>
                    @endif
                </div>
            </div>

            <div class="card mt-4">
                <div class="card-header">
                    <h5 class="card-title mb-0">إجراءات سريعة</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('expenses.create') }}" class="btn btn-success">
                            <i class="fas fa-plus me-1"></i>
                            إضافة مصروف جديد
                        </a>
                        <a href="{{ route('expenses.category-summary') }}" class="btn btn-info">
                            <i class="fas fa-chart-pie me-1"></i>
                            تقرير الفئات
                        </a>
                        <a href="{{ route('expenses.monthly') }}" class="btn btn-primary">
                            <i class="fas fa-calendar me-1"></i>
                            التقرير الشهري
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
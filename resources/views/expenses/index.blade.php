@extends('layouts.app')

@section('title', 'المصروفات - نظام إدارة الشركة')

@section('page-header')
    <div class="page-title">
        <h1><i class="fas fa-money-bill-wave"></i> إدارة المصروفات</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" style="color: rgba(255,255,255,0.8);">الرئيسية</a></li>
                <li class="breadcrumb-item active" aria-current="page">المصروفات</li>
            </ol>
        </nav>
    </div>
@endsection

@section('content')
    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-right-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col me-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                إجمالي المصروفات
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($stats['total_amount'] ?? 0, 2) }} ج.م</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-money-bill-wave fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-right-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col me-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                أجور العمال
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($stats['wages_amount'] ?? 0, 2) }} ج.م</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-hard-hat fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-right-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col me-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                مصروفات الشهر
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($stats['monthly_amount'] ?? 0, 2) }} ج.م</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-calendar-alt fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-right-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col me-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                عدد المصروفات
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total_count'] ?? 0 }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-list fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('expenses.index') }}">
                <div class="row">
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label for="search" class="form-label">البحث</label>
                            <input type="text" class="form-control" id="search" name="search"
                                   value="{{ request('search') }}" placeholder="وصف المصروف أو رقم الإيصال...">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="mb-3">
                            <label for="category" class="form-label">الفئة</label>
                            <select class="form-select" id="category" name="category">
                                <option value="">جميع الفئات</option>
                                <option value="wages" {{ request('category') == 'wages' ? 'selected' : '' }}>أجور عمال</option>
                                <option value="transportation" {{ request('category') == 'transportation' ? 'selected' : '' }}>نقل وتوصيل</option>
                                <option value="electricity" {{ request('category') == 'electricity' ? 'selected' : '' }}>كهرباء</option>
                                <option value="water" {{ request('category') == 'water' ? 'selected' : '' }}>مياه</option>
                                <option value="telephone" {{ request('category') == 'telephone' ? 'selected' : '' }}>هاتف</option>
                                <option value="materials" {{ request('category') == 'materials' ? 'selected' : '' }}>مواد خام</option>
                                <option value="maintenance" {{ request('category') == 'maintenance' ? 'selected' : '' }}>صيانة</option>
                                <option value="other" {{ request('category') == 'other' ? 'selected' : '' }}>أخرى</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="mb-3">
                            <label for="date_from" class="form-label">من تاريخ</label>
                            <input type="date" class="form-control" id="date_from" name="date_from"
                                   value="{{ request('date_from') }}">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="mb-3">
                            <label for="date_to" class="form-label">إلى تاريخ</label>
                            <input type="date" class="form-control" id="date_to" name="date_to"
                                   value="{{ request('date_to') }}">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="mb-3">
                            <label for="worker_id" class="form-label">العامل</label>
                            <select class="form-select" id="worker_id" name="worker_id">
                                <option value="">جميع العمال</option>
                                @foreach($workers as $worker)
                                    <option value="{{ $worker->id }}" {{ request('worker_id') == $worker->id ? 'selected' : '' }}>
                                        {{ $worker->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-1">
                        <div class="mb-3">
                            <label class="form-label">&nbsp;</label>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-outline-primary">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Expenses Table -->
    <div class="card shadow">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">قائمة المصروفات</h6>
            <div>
                <button class="btn btn-sm btn-outline-success" data-export="csv">
                    <i class="fas fa-file-csv me-1"></i>
                    تصدير CSV
                </button>
                <button class="btn btn-sm btn-outline-primary" data-print>
                    <i class="fas fa-print me-1"></i>
                    طباعة
                </button>
            </div>
        </div>
        <div class="card-body">
            @if($expenses->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered" width="100%" cellspacing="0">
                        <thead>
                        <tr>
                            <th>التاريخ</th>
                            <th>الوصف</th>
                            <th>الفئة</th>
                            <th>المبلغ</th>
                            <th>الطلب المرتبط</th>
                            <th>العامل</th>
                            <th>رقم الإيصال</th>
                            <th>الإجراءات</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($expenses as $expense)
                            <tr>
                                <td>{{ $expense->expense_date->format('Y/m/d') }}</td>
                                <td>
                                    <strong>{{ $expense->description }}</strong>
                                    @if($expense->notes)
                                        <br><small class="text-muted">{{ Str::limit($expense->notes, 50) }}</small>
                                    @endif
                                </td>
                                <td>
                                <span class="badge bg-{{
                                    $expense->category == 'wages' ? 'warning' :
                                    ($expense->category == 'transportation' ? 'info' :
                                    ($expense->category == 'materials' ? 'success' : 'secondary'))
                                }}">
                                    {{ $expense->category_name }}
                                </span>
                                </td>
                                <td>
                                    <strong class="text-danger">{{ number_format($expense->amount, 2) }} ج.م</strong>
                                </td>
                                <td>
                                    @if($expense->order)
                                        <a href="{{ route('orders.show', $expense->order) }}" class="text-decoration-none">
                                            {{ $expense->order->order_number }}
                                        </a>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($expense->worker)
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm bg-warning rounded-circle d-flex align-items-center justify-content-center me-2">
                                                <i class="fas fa-hard-hat text-white"></i>
                                            </div>
                                            <div>
                                                <strong>{{ $expense->worker->name }}</strong>
                                                <br><small class="text-muted">{{ $expense->worker->job_type_name }}</small>
                                            </div>
                                        </div>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>{{ $expense->receipt_number ?? '-' }}</td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('expenses.show', $expense) }}" class="btn btn-sm btn-outline-info" title="عرض">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('expenses.edit', $expense) }}" class="btn btn-sm btn-outline-primary" title="تعديل">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-outline-danger"
                                                onclick="confirmDelete({{ $expense->id }})" title="حذف">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                        <tfoot class="table-primary">
                        <tr>
                            <th colspan="3">الإجمالي</th>
                            <th>{{ number_format($expenses->sum('amount'), 2) }} ج.م</th>
                            <th colspan="4"></th>
                        </tr>
                        </tfoot>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-4">
                    {{ $expenses->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-money-bill-wave fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">لا توجد مصروفات</h5>
                    <p class="text-muted">لم يتم العثور على أي مصروفات. قم بإضافة مصروف جديد للبدء.</p>
                    <a href="{{ route('expenses.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>
                        إضافة مصروف جديد
                    </a>
                </div>
            @endif
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function confirmDelete(expenseId) {
            if (confirm('هل أنت متأكد من حذف هذا المصروف؟ لا يمكن التراجع عن هذا الإجراء.')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = `/expenses/${expenseId}`;
                form.innerHTML = `
            @csrf
                @method('DELETE')
                `;
                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>
@endpush

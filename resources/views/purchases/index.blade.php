@extends('layouts.app')

@section('title', 'إدارة المشتريات')

@section('page-header')
    <div class="page-title">
        <h1><i class="fas fa-shopping-bag"></i> إدارة المشتريات</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" style="color: rgba(255,255,255,0.8);">الرئيسية</a></li>
                <li class="breadcrumb-item active" aria-current="page">المشتريات</li>
            </ol>
        </nav>
    </div>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h2 class="page-title">إدارة المشتريات</h2>
                    <div class="d-flex gap-2">
                        <a href="{{ route('purchases.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus me-1"></i>
                            إضافة مشترى جديد
                        </a>
                        <button class="btn btn-success" onclick="exportPurchases()">
                            <i class="fas fa-download me-1"></i>
                            تصدير
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <div class="display-6 text-primary mb-2">
                        <i class="fas fa-shopping-bag"></i>
                    </div>
                    <h4 class="card-title">{{ $totalPurchases ?? 0 }}</h4>
                    <p class="text-muted">إجمالي المشتريات</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <div class="display-6 text-success mb-2">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    <h4 class="card-title">${{ number_format($totalAmount ?? 0, 2) }}</h4>
                    <p class="text-muted">إجمالي القيمة</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <div class="display-6 text-warning mb-2">
                        <i class="fas fa-clock"></i>
                    </div>
                    <h4 class="card-title">{{ $pendingPurchases ?? 0 }}</h4>
                    <p class="text-muted">في الانتظار</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <div class="display-6 text-info mb-2">
                        <i class="fas fa-calendar-day"></i>
                    </div>
                    <h4 class="card-title">{{ $thisMonthPurchases ?? 0 }}</h4>
                    <p class="text-muted">هذا الشهر</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form method="GET" action="{{ route('purchases.index') }}" class="row g-3">
                        <div class="col-md-3">
                            <label for="search" class="form-label">البحث</label>
                            <input type="text" class="form-control" id="search" name="search" 
                                   value="{{ request('search') }}" placeholder="اسم المورد أو نوع المادة...">
                        </div>
                        
                        <div class="col-md-2">
                            <label for="status" class="form-label">الحالة</label>
                            <select class="form-select" id="status" name="status">
                                <option value="">جميع الحالات</option>
                                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>في الانتظار</option>
                                <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>موافق عليه</option>
                                <option value="received" {{ request('status') == 'received' ? 'selected' : '' }}>تم الاستلام</option>
                                <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>ملغي</option>
                            </select>
                        </div>
                        
                        <div class="col-md-2">
                            <label for="material_type" class="form-label">نوع المادة</label>
                            <select class="form-select" id="material_type" name="material_type">
                                <option value="">جميع الأنواع</option>
                                <option value="wood" {{ request('material_type') == 'wood' ? 'selected' : '' }}>خشب</option>
                                <option value="metal" {{ request('material_type') == 'metal' ? 'selected' : '' }}>معدن</option>
                                <option value="fabric" {{ request('material_type') == 'fabric' ? 'selected' : '' }}>قماش</option>
                                <option value="foam" {{ request('material_type') == 'foam' ? 'selected' : '' }}>إسفنج</option>
                                <option value="hardware" {{ request('material_type') == 'hardware' ? 'selected' : '' }}>أدوات</option>
                                <option value="other" {{ request('material_type') == 'other' ? 'selected' : '' }}>أخرى</option>
                            </select>
                        </div>
                        
                        <div class="col-md-2">
                            <label for="date_from" class="form-label">من تاريخ</label>
                            <input type="date" class="form-control" id="date_from" name="date_from" 
                                   value="{{ request('date_from') }}">
                        </div>
                        
                        <div class="col-md-2">
                            <label for="date_to" class="form-label">إلى تاريخ</label>
                            <input type="date" class="form-control" id="date_to" name="date_to" 
                                   value="{{ request('date_to') }}">
                        </div>
                        
                        <div class="col-md-1">
                            <label class="form-label">&nbsp;</label>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Success/Error Messages -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Purchases Table -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">قائمة المشتريات</h5>
                </div>
                <div class="card-body">
                    @if(isset($purchases) && $purchases->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>رقم المشترى</th>
                                        <th>اسم المورد</th>
                                        <th>نوع المادة</th>
                                        <th>الكمية</th>
                                        <th>سعر الوحدة</th>
                                        <th>الإجمالي</th>
                                        <th>الحالة</th>
                                        <th>التاريخ</th>
                                        <th>الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($purchases as $purchase)
                                    <tr>
                                        <td>
                                            <strong>#{{ $purchase->id ?? 'N/A' }}</strong>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar avatar-sm me-2 bg-primary">
                                                    <i class="fas fa-store text-white"></i>
                                                </div>
                                                <div>
                                                    <div class="fw-bold">{{ $purchase->supplier_name ?? 'غير محدد' }}</div>
                                                    @if($purchase->supplier_contact)
                                                        <small class="text-muted">{{ $purchase->supplier_contact }}</small>
                                                    @endif
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-info">
                                                @switch($purchase->material_type ?? 'other')
                                                    @case('wood') خشب @break
                                                    @case('metal') معدن @break
                                                    @case('fabric') قماش @break
                                                    @case('foam') إسفنج @break
                                                    @case('hardware') أدوات @break
                                                    @default أخرى
                                                @endswitch
                                            </span>
                                        </td>
                                        <td>
                                            <strong>{{ $purchase->quantity ?? 0 }}</strong>
                                            @if($purchase->unit)
                                                <small class="text-muted">{{ $purchase->unit }}</small>
                                            @endif
                                        </td>
                                        <td>${{ number_format($purchase->unit_price ?? 0, 2) }}</td>
                                        <td>
                                            <strong class="text-success">
                                                ${{ number_format($purchase->total_price ?? 0, 2) }}
                                            </strong>
                                        </td>
                                        <td>
                                            @switch($purchase->status ?? 'pending')
                                                @case('pending')
                                                    <span class="badge bg-warning">في الانتظار</span>
                                                    @break
                                                @case('approved')
                                                    <span class="badge bg-info">موافق عليه</span>
                                                    @break
                                                @case('received')
                                                    <span class="badge bg-success">تم الاستلام</span>
                                                    @break
                                                @case('cancelled')
                                                    <span class="badge bg-danger">ملغي</span>
                                                    @break
                                                @default
                                                    <span class="badge bg-secondary">غير محدد</span>
                                            @endswitch
                                        </td>
                                        <td>
                                            <div>{{ $purchase->purchase_date ? \Carbon\Carbon::parse($purchase->purchase_date)->format('Y-m-d') : 'غير محدد' }}</div>
                                            @if($purchase->created_at)
                                                <small class="text-muted">{{ $purchase->created_at->diffForHumans() }}</small>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('purchases.show', $purchase) }}" 
                                                   class="btn btn-sm btn-outline-info" title="عرض">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('purchases.edit', $purchase) }}" 
                                                   class="btn btn-sm btn-outline-warning" title="تعديل">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <form action="{{ route('purchases.destroy', $purchase) }}" 
                                                      method="POST" class="d-inline" 
                                                      onsubmit="return confirm('هل أنت متأكد من حذف هذا المشترى؟')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="حذف">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        @if(method_exists($purchases, 'links'))
                            <div class="d-flex justify-content-center mt-4">
                                {{ $purchases->links() }}
                            </div>
                        @endif
                    @else
                        <div class="text-center py-5">
                            <div class="display-1 text-muted mb-3">
                                <i class="fas fa-shopping-bag"></i>
                            </div>
                            <h4 class="text-muted">لا توجد مشتريات</h4>
                            <p class="text-muted">لم يتم العثور على أي مشتريات. ابدأ بإضافة مشترى جديد.</p>
                            <a href="{{ route('purchases.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus me-1"></i>
                                إضافة مشترى جديد
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.avatar {
    width: 32px;
    height: 32px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
}

.page-header {
    margin-bottom: 2rem;
    padding-bottom: 1rem;
    border-bottom: 1px solid #dee2e6;
}

.card {
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    border: 1px solid rgba(0, 0, 0, 0.125);
}

.table th {
    border-top: none;
    font-weight: 600;
    color: #495057;
    background-color: #f8f9fa;
}

.btn-group .btn {
    border-radius: 0.25rem;
    margin-right: 2px;
}

.alert {
    border: none;
    border-radius: 0.5rem;
}
</style>
@endsection

@push('scripts')
<script>
    function exportPurchases() {
        // Get current filters
        const params = new URLSearchParams(window.location.search);
        params.set('export', 'true');
        
        // Create download link
        const exportUrl = '{{ route("purchases.index") }}?' + params.toString();
        window.open(exportUrl, '_blank');
    }

    // Auto-hide alerts after 5 seconds
    document.addEventListener('DOMContentLoaded', function() {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(function(alert) {
            setTimeout(function() {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            }, 5000);
        });
    });
</script>
@endpush
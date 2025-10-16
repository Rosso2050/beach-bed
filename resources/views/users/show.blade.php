@extends('layouts.app')

@section('title', 'عرض المستخدم - نظام إدارة الشركة')

@section('page-header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="h3 mb-0">تفاصيل المستخدم</h1>
            <p class="text-muted mb-0">عرض معلومات المستخدم: {{ $user->name }}</p>
        </div>
        <div>
            <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-right me-2"></i>
                العودة للقائمة
            </a>
        </div>
    </div>
@endsection

@section('content')
    <div class="row">
        <div class="col-lg-8">
            <!-- User Information Card -->
            <div class="card shadow mb-4">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">المعلومات الأساسية</h5>
                    <div class="d-flex gap-2">
                        @can('update', $user)
                            <a href="{{ route('users.edit', $user) }}" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-edit me-1"></i>
                                تعديل
                            </a>
                        @endcan
                        @can('delete', $user)
                            @if($user->id !== auth()->id())
                                <form action="{{ route('users.destroy', $user) }}" method="POST" class="d-inline" 
                                      onsubmit="return confirm('هل أنت متأكد من حذف هذا المستخدم؟')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="fas fa-trash me-1"></i>
                                        حذف
                                    </button>
                                </form>
                            @endif
                        @endcan
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label text-muted">الاسم الكامل</label>
                                <div class="fw-bold">{{ $user->name }}</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label text-muted">البريد الإلكتروني</label>
                                <div class="fw-bold">
                                    {{ $user->email }}
                                    @if($user->email_verified_at)
                                        <span class="badge bg-success ms-2">
                                            <i class="fas fa-check-circle me-1"></i>
                                            مؤكد
                                        </span>
                                    @else
                                        <span class="badge bg-warning ms-2">
                                            <i class="fas fa-exclamation-circle me-1"></i>
                                            غير مؤكد
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label text-muted">الدور</label>
                                <div class="fw-bold">
                                    <span class="badge bg-{{ $user->getRoleBadgeColor() }} fs-6">
                                        {{ $user->getRoleDisplayName() }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label text-muted">رقم الهاتف</label>
                                <div class="fw-bold">
                                    {{ $user->phone ?? 'غير محدد' }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label text-muted">حالة الحساب</label>
                                <div>
                                    @if($user->is_active)
                                        <span class="badge bg-success fs-6">
                                            <i class="fas fa-check-circle me-1"></i>
                                            نشط
                                        </span>
                                    @else
                                        <span class="badge bg-danger fs-6">
                                            <i class="fas fa-times-circle me-1"></i>
                                            غير نشط
                                        </span>
                                    @endif
                                    @can('update', $user)
                                        @if($user->id !== auth()->id())
                                            <form action="{{ route('users.toggle-status', $user) }}" method="POST" class="d-inline ms-2">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="btn btn-sm btn-outline-{{ $user->is_active ? 'warning' : 'success' }}">
                                                    <i class="fas fa-{{ $user->is_active ? 'pause' : 'play' }} me-1"></i>
                                                    {{ $user->is_active ? 'إلغاء التفعيل' : 'تفعيل' }}
                                                </button>
                                            </form>
                                        @endif
                                    @endcan
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label text-muted">تاريخ الإنشاء</label>
                                <div class="fw-bold">{{ $user->created_at->format('Y-m-d H:i') }}</div>
                            </div>
                        </div>
                    </div>

                    @if($user->email_verified_at)
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label text-muted">تاريخ تأكيد البريد</label>
                                    <div class="fw-bold">{{ $user->email_verified_at->format('Y-m-d H:i') }}</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label text-muted">آخر تحديث</label>
                                    <div class="fw-bold">{{ $user->updated_at->format('Y-m-d H:i') }}</div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Role Permissions Card -->
            <div class="card shadow mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">صلاحيات الدور</h5>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <h6 class="alert-heading">{{ $user->getRoleDisplayName() }}</h6>
                        <p class="mb-0">{{ $user->getRoleDescription() }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Statistics Card -->
            <div class="card shadow mb-4">
                <div class="card-header bg-white">
                    <h5 class="mb-0">الإحصائيات</h5>
                </div>
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-12 mb-3">
                            <div class="border rounded p-3">
                                <h4 class="text-primary mb-1">{{ $user->orders_count ?? 0 }}</h4>
                                <small class="text-muted">إجمالي الطلبات</small>
                            </div>
                        </div>
                    </div>
                    
                    @if($user->role === 'sales_rep')
                        <div class="row text-center">
                            <div class="col-6 mb-3">
                                <div class="border rounded p-3">
                                    <h5 class="text-success mb-1">{{ $user->active_orders_count ?? 0 }}</h5>
                                    <small class="text-muted">طلبات نشطة</small>
                                </div>
                            </div>
                            <div class="col-6 mb-3">
                                <div class="border rounded p-3">
                                    <h5 class="text-info mb-1">{{ $user->clients_count ?? 0 }}</h5>
                                    <small class="text-muted">العملاء</small>
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="mt-3">
                        <small class="text-muted">آخر نشاط:</small>
                        <div class="fw-bold">
                            @if($user->last_login_at)
                                {{ $user->last_login_at->diffForHumans() }}
                            @else
                                لم يسجل دخول من قبل
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions Card -->
            <div class="card shadow">
                <div class="card-header bg-white">
                    <h5 class="mb-0">إجراءات سريعة</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        @can('update', $user)
                            <a href="{{ route('users.edit', $user) }}" class="btn btn-outline-primary">
                                <i class="fas fa-edit me-2"></i>
                                تعديل المعلومات
                            </a>
                        @endcan

                        @if($user->role === 'sales_rep')
                            <a href="{{ route('orders.index', ['sales_rep' => $user->id]) }}" class="btn btn-outline-info">
                                <i class="fas fa-shopping-cart me-2"></i>
                                عرض الطلبات
                            </a>
                            <a href="{{ route('clients.index', ['sales_rep' => $user->id]) }}" class="btn btn-outline-success">
                                <i class="fas fa-users me-2"></i>
                                عرض العملاء
                            </a>
                        @endif

                        @if(!$user->email_verified_at && auth()->user()->role === 'admin')
                            <form action="{{ route('users.resend-verification', $user) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-outline-warning w-100">
                                    <i class="fas fa-envelope me-2"></i>
                                    إرسال رابط التأكيد
                                </button>
                            </form>
                        @endif

                        @can('delete', $user)
                            @if($user->id !== auth()->id())
                                <form action="{{ route('users.destroy', $user) }}" method="POST" 
                                      onsubmit="return confirm('هل أنت متأكد من حذف هذا المستخدم؟ سيتم حذف جميع البيانات المرتبطة به.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger w-100">
                                        <i class="fas fa-trash me-2"></i>
                                        حذف المستخدم
                                    </button>
                                </form>
                            @endif
                        @endcan
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
<style>
.badge.fs-6 {
    font-size: 0.875rem !important;
}

.card-body .row .col-md-6 .mb-3:last-child {
    margin-bottom: 0 !important;
}

.border.rounded.p-3 {
    background-color: #f8f9fa;
    transition: all 0.3s ease;
}

.border.rounded.p-3:hover {
    background-color: #e9ecef;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

.alert-info {
    border-left: 4px solid #0dcaf0;
}
</style>
@endpush
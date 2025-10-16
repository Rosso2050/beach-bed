@extends('layouts.app')

@section('title', 'إدارة الأدوار - نظام إدارة الشركة')

@section('page-header')
    <div class="page-title">
        <h1><i class="fas fa-user-shield"></i> إدارة الأدوار</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" style="color: rgba(255,255,255,0.8);">الرئيسية</a></li>
                <li class="breadcrumb-item active" aria-current="page">الأدوار</li>
            </ol>
        </nav>
    </div>
@endsection

@section('content')

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">قائمة الأدوار</h5>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>#</th>
                                    <th>اسم الدور</th>
                                    <th>الوصف</th>
                                    <th>عدد المستخدمين</th>
                                    <th>تاريخ الإنشاء</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach(\App\Models\User::ROLES as $roleKey => $roleName)
                                    @php $userCount = \App\Models\User::where('role', $roleKey)->count(); @endphp
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        <strong>{{ $roleName }}</strong>
                                        @if($roleKey === 'admin')
                                            <span class="badge bg-danger ms-1">مدير النظام</span>
                                        @elseif($roleKey === 'accountant')
                                            <span class="badge bg-warning ms-1">محاسب</span>
                                        @elseif($roleKey === 'sales_rep')
                                            <span class="badge bg-success ms-1">مندوب مبيعات</span>
                                        @elseif($roleKey === 'employee')
                                            <span class="badge bg-info ms-1">موظف</span>
                                        @endif
                                    </td>
                                    <td>دور {{ $roleName }} في النظام</td>
                                    <td>
                                        <span class="badge bg-secondary">{{ $userCount }}</span>
                                    </td>
                                    <td>{{ now()->format('Y-m-d') }}</td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('roles.show', $roleKey) }}" class="btn btn-sm btn-info" title="عرض">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('roles.edit', $roleKey) }}" class="btn btn-sm btn-warning" title="تعديل">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            @if($roleKey !== 'admin')
                                            <form action="{{ route('roles.destroy', $roleKey) }}" method="POST" class="d-inline" 
                                                  onsubmit="return confirm('هل أنت متأكد من حذف هذا الدور؟')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" title="حذف">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                            @else
                                            <button type="button" class="btn btn-sm btn-secondary" disabled title="لا يمكن حذف دور المدير">
                                                <i class="fas fa-lock"></i>
                                            </button>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mt-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="card-title">إجمالي الأدوار</h5>
                            <h2 class="mb-0">{{ count(\App\Models\User::ROLES) }}</h2>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-users-cog fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="card-title">المستخدمين النشطين</h5>
                            <h2 class="mb-0">{{ \App\Models\User::where('is_active', 1)->count() }}</h2>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-user-check fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="card-title">المحاسبين</h5>
                            <h2 class="mb-0">{{ \App\Models\User::where('role', 'accountant')->count() }}</h2>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-calculator fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h5 class="card-title">المديرين</h5>
                            <h2 class="mb-0">{{ \App\Models\User::where('role', 'admin')->count() }}</h2>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-user-shield fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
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
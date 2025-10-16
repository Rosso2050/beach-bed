@extends('layouts.app')

@section('title', 'تفاصيل الدور')

@section('page-header')
<div class="page-title">
    <div class="d-flex align-items-center">
        <i class="fas fa-eye text-primary me-3"></i>
        <div>
            <h1 class="mb-0">تفاصيل الدور</h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0">
                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">الرئيسية</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('roles.index') }}">الأدوار</a></li>
                    <li class="breadcrumb-item active" aria-current="page">تفاصيل الدور</li>
                </ol>
            </nav>
        </div>
    </div>
</div>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
    </div>

    <!-- Role Information Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <div class="display-6 text-primary mb-2">
                        <i class="fas fa-user-tag"></i>
                    </div>
                    <h5 class="card-title">{{ $role->display_name ?? $role->name }}</h5>
                    <p class="text-muted">اسم الدور</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <div class="display-6 text-success mb-2">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h5 class="card-title">
                        @if($role->status === 'active')
                            <span class="badge bg-success">نشط</span>
                        @else
                            <span class="badge bg-danger">غير نشط</span>
                        @endif
                    </h5>
                    <p class="text-muted">الحالة</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <div class="display-6 text-warning mb-2">
                        <i class="fas fa-layer-group"></i>
                    </div>
                    <h5 class="card-title">
                        @if($role->level)
                            مستوى {{ $role->level }}
                        @else
                            غير محدد
                        @endif
                    </h5>
                    <p class="text-muted">مستوى الصلاحية</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <div class="display-6 text-info mb-2">
                        <i class="fas fa-users"></i>
                    </div>
                    <h5 class="card-title">{{ $role->users_count ?? 0 }}</h5>
                    <p class="text-muted">عدد المستخدمين</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Role Details -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-info-circle me-2"></i>
                        معلومات الدور
                    </h5>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <td class="fw-bold text-muted" style="width: 30%;">اسم الدور:</td>
                            <td>
                                <code>{{ $role->name }}</code>
                                @if($role->name === 'admin')
                                    <span class="badge bg-danger ms-2">دور النظام</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td class="fw-bold text-muted">الاسم المعروض:</td>
                            <td>{{ $role->display_name ?? 'غير محدد' }}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold text-muted">الوصف:</td>
                            <td>{{ $role->description ?? 'لا يوجد وصف' }}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold text-muted">تاريخ الإنشاء:</td>
                            <td>{{ $role->created_at ? $role->created_at->format('Y-m-d H:i') : 'غير محدد' }}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold text-muted">آخر تحديث:</td>
                            <td>{{ $role->updated_at ? $role->updated_at->format('Y-m-d H:i') : 'غير محدد' }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <!-- Permissions -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-key me-2"></i>
                        الصلاحيات
                        @if($role->name === 'admin')
                            <span class="badge bg-success ms-2">جميع الصلاحيات</span>
                        @endif
                    </h5>
                </div>
                <div class="card-body">
                    @if($role->name === 'admin')
                        <div class="alert alert-success">
                            <i class="fas fa-crown me-2"></i>
                            هذا الدور يملك جميع الصلاحيات في النظام تلقائياً.
                        </div>
                    @else
                        @php
                            $permissions = $role->permissions ?? [];
                            if (is_string($permissions)) {
                                $permissions = json_decode($permissions, true) ?? [];
                            }
                            
                            $permissionGroups = [
                                'clients' => ['name' => 'إدارة العملاء', 'color' => 'primary', 'icon' => 'users'],
                                'orders' => ['name' => 'إدارة الطلبات', 'color' => 'success', 'icon' => 'shopping-cart'],
                                'purchases' => ['name' => 'إدارة المشتريات', 'color' => 'warning', 'icon' => 'shopping-bag'],
                                'expenses' => ['name' => 'إدارة المصروفات', 'color' => 'danger', 'icon' => 'money-bill'],
                                'users' => ['name' => 'إدارة المستخدمين', 'color' => 'info', 'icon' => 'user-cog'],
                                'roles' => ['name' => 'إدارة الأدوار', 'color' => 'secondary', 'icon' => 'user-tag'],
                                'settings' => ['name' => 'إدارة الإعدادات', 'color' => 'dark', 'icon' => 'cog'],
                                'reports' => ['name' => 'التقارير', 'color' => 'light', 'icon' => 'chart-bar'],
                                'analytics' => ['name' => 'الإحصائيات', 'color' => 'purple', 'icon' => 'analytics']
                            ];
                            
                            $actions = [
                                'view' => 'عرض',
                                'create' => 'إضافة',
                                'edit' => 'تعديل',
                                'delete' => 'حذف',
                                'manage' => 'إدارة',
                                'export' => 'تصدير'
                            ];
                        @endphp

                        @if(empty($permissions))
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle me-2"></i>
                                لا توجد صلاحيات محددة لهذا الدور.
                            </div>
                        @else
                            <div class="row">
                                @foreach($permissionGroups as $group => $groupInfo)
                                    @php
                                        $groupPermissions = array_filter($permissions, function($permission) use ($group) {
                                            return strpos($permission, $group . '.') === 0;
                                        });
                                    @endphp
                                    
                                    @if(!empty($groupPermissions))
                                        <div class="col-12 mb-3">
                                            <div class="border rounded p-3">
                                                <h6 class="text-{{ $groupInfo['color'] }} mb-2">
                                                    <i class="fas fa-{{ $groupInfo['icon'] }} me-2"></i>
                                                    {{ $groupInfo['name'] }}
                                                </h6>
                                                <div class="d-flex flex-wrap gap-1">
                                                    @foreach($groupPermissions as $permission)
                                                        @php
                                                            $action = explode('.', $permission)[1] ?? '';
                                                            $actionName = $actions[$action] ?? $action;
                                                        @endphp
                                                        <span class="badge bg-{{ $groupInfo['color'] }}">{{ $actionName }}</span>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Users with this Role -->
    @if(isset($role->users) && $role->users->count() > 0)
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-users me-2"></i>
                        المستخدمون الذين يملكون هذا الدور ({{ $role->users->count() }})
                    </h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>الاسم</th>
                                    <th>البريد الإلكتروني</th>
                                    <th>الحالة</th>
                                    <th>تاريخ الانضمام</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($role->users as $user)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar avatar-sm me-2">
                                                <span class="avatar-initial bg-primary">{{ substr($user->name, 0, 1) }}</span>
                                            </div>
                                            {{ $user->name }}
                                        </div>
                                    </td>
                                    <td>{{ $user->email }}</td>
                                    <td>
                                        @if($user->is_active)
                                            <span class="badge bg-success">نشط</span>
                                        @else
                                            <span class="badge bg-danger">غير نشط</span>
                                        @endif
                                    </td>
                                    <td>{{ $user->created_at ? $user->created_at->format('Y-m-d') : 'غير محدد' }}</td>
                                    <td>
                                        <a href="{{ route('users.show', $user) }}" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye"></i>
                                        </a>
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
    @endif

    <!-- Activity Timeline -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">
                        <i class="fas fa-history me-2"></i>
                        التواريخ المهمة
                    </h5>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        <div class="timeline-item">
                            <div class="timeline-marker bg-success"></div>
                            <div class="timeline-content">
                                <h6 class="timeline-title">تم إنشاء الدور</h6>
                                <p class="timeline-description">
                                    {{ $role->created_at ? $role->created_at->format('Y-m-d H:i:s') : 'غير محدد' }}
                                </p>
                            </div>
                        </div>
                        
                        @if($role->updated_at && $role->updated_at != $role->created_at)
                        <div class="timeline-item">
                            <div class="timeline-marker bg-warning"></div>
                            <div class="timeline-content">
                                <h6 class="timeline-title">آخر تحديث</h6>
                                <p class="timeline-description">
                                    {{ $role->updated_at->format('Y-m-d H:i:s') }}
                                </p>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.timeline {
    position: relative;
    padding-left: 30px;
}

.timeline::before {
    content: '';
    position: absolute;
    left: 15px;
    top: 0;
    bottom: 0;
    width: 2px;
    background: #dee2e6;
}

.timeline-item {
    position: relative;
    margin-bottom: 20px;
}

.timeline-marker {
    position: absolute;
    left: -23px;
    top: 5px;
    width: 16px;
    height: 16px;
    border-radius: 50%;
    border: 2px solid #fff;
    box-shadow: 0 0 0 2px #dee2e6;
}

.timeline-content {
    background: #f8f9fa;
    padding: 15px;
    border-radius: 8px;
    border-left: 3px solid #007bff;
}

.timeline-title {
    margin-bottom: 5px;
    font-size: 14px;
    font-weight: 600;
}

.timeline-description {
    margin: 0;
    font-size: 13px;
    color: #6c757d;
}

.avatar {
    width: 32px;
    height: 32px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
}

.avatar-initial {
    color: #fff;
    font-weight: 600;
    font-size: 14px;
}
</style>
@endsection
@extends('layouts.app')

@section('title', 'تعديل الدور')

@section('page-header')
    <div class="page-title">
        <div class="d-flex align-items-center">
            <i class="fas fa-edit text-primary me-3"></i>
            <div>
                <h1 class="mb-0">تعديل الدور</h1>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">الرئيسية</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('roles.index') }}">الأدوار</a></li>
                        <li class="breadcrumb-item active" aria-current="page">تعديل الدور</li>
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
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title">تعديل الدور: {{ $role->name }}</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('roles.update', $roleKey) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="role_name" class="form-label">اسم الدور</label>
                                        <input type="text" class="form-control" id="role_name"
                                               value="{{ $role->name }}" readonly>
                                        <small class="text-muted">لا يمكن تغيير اسم الدور</small>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="role_key" class="form-label">مفتاح الدور</label>
                                        <input type="text" class="form-control" id="role_key"
                                               value="{{ $role->key }}" readonly>
                                        <input type="hidden" name="role" value="{{ $role->key }}">
                                    </div>
                                </div>
                            </div>

                            <hr>

                            <h5 class="mb-3">صلاحيات النماذج</h5>
                            <p class="text-muted mb-4">حدد النماذج التي يمكن لهذا الدور الوصول إليها والعمليات
                                المسموحة</p>

                            <div class="row">
                                <!-- Clients Model -->
                                <div class="col-md-6 mb-4">
                                    <div class="card border">
                                        <div class="card-header bg-light">
                                            <h6 class="mb-0">
                                                <i class="fas fa-users text-primary me-2"></i>
                                                العملاء (Clients)
                                            </h6>
                                        </div>
                                        <div class="card-body">
                                            @php
                                                $clientPermissions = app(\App\Http\Controllers\RoleController::class)->getRolePermissions($role)['clients'] ?? [];
                                            @endphp
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox"
                                                       name="permissions[clients][]" value="view" id="clients_view"
                                                    {{ in_array('view', $clientPermissions) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="clients_view">عرض</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox"
                                                       name="permissions[clients][]" value="create" id="clients_create"
                                                    {{ in_array('create', $clientPermissions) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="clients_create">إضافة</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox"
                                                       name="permissions[clients][]" value="edit" id="clients_edit"
                                                    {{ in_array('edit', $clientPermissions) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="clients_edit">تعديل</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox"
                                                       name="permissions[clients][]" value="delete" id="clients_delete"
                                                    {{ in_array('delete', $clientPermissions) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="clients_delete">حذف</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Orders Model -->
                                <div class="col-md-6 mb-4">
                                    <div class="card border">
                                        <div class="card-header bg-light">
                                            <h6 class="mb-0">
                                                <i class="fas fa-shopping-cart text-success me-2"></i>
                                                الطلبات (Orders)
                                            </h6>
                                        </div>
                                        <div class="card-body">
                                            @php
                                                $orderPermissions = app(\App\Http\Controllers\RoleController::class)->getRolePermissions($role)['orders'] ?? [];
                                            @endphp
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox"
                                                       name="permissions[orders][]" value="view" id="orders_view"
                                                    {{ in_array('view', $orderPermissions) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="orders_view">عرض</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox"
                                                       name="permissions[orders][]" value="create" id="orders_create"
                                                    {{ in_array('create', $orderPermissions) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="orders_create">إضافة</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox"
                                                       name="permissions[orders][]" value="edit" id="orders_edit"
                                                    {{ in_array('edit', $orderPermissions) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="orders_edit">تعديل</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox"
                                                       name="permissions[orders][]" value="delete" id="orders_delete"
                                                    {{ in_array('delete', $orderPermissions) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="orders_delete">حذف</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Worker Hours Model -->
                                <div class="col-md-6 mb-4">
                                    <div class="card border">
                                        <div class="card-header bg-light">
                                            <h6 class="mb-0">
                                                <i class="fas fa-clock text-warning me-2"></i>
                                                ساعات العمل (Worker Hours)
                                            </h6>
                                        </div>
                                        <div class="card-body">
                                            @php
                                                $workerHoursPermissions = app(\App\Http\Controllers\RoleController::class)->getRolePermissions($role)['worker_hours'] ?? [];
                                            @endphp
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox"
                                                       name="permissions[worker_hours][]" value="view"
                                                       id="worker_hours_view"
                                                    {{ in_array('view', $workerHoursPermissions) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="worker_hours_view">عرض</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox"
                                                       name="permissions[worker_hours][]" value="create"
                                                       id="worker_hours_create"
                                                    {{ in_array('create', $workerHoursPermissions) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="worker_hours_create">إضافة</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox"
                                                       name="permissions[worker_hours][]" value="edit"
                                                       id="worker_hours_edit"
                                                    {{ in_array('edit', $workerHoursPermissions) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="worker_hours_edit">تعديل</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox"
                                                       name="permissions[worker_hours][]" value="delete"
                                                       id="worker_hours_delete"
                                                    {{ in_array('delete', $workerHoursPermissions) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="worker_hours_delete">حذف</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Users Model -->
                                <div class="col-md-6 mb-4">
                                    <div class="card border">
                                        <div class="card-header bg-light">
                                            <h6 class="mb-0">
                                                <i class="fas fa-user-cog text-info me-2"></i>
                                                المستخدمين (Users)
                                            </h6>
                                        </div>
                                        <div class="card-body">
                                            @php
                                                $userPermissions = app(\App\Http\Controllers\RoleController::class)->getRolePermissions($role)['users'] ?? [];
                                            @endphp
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox"
                                                       name="permissions[users][]" value="view" id="users_view"
                                                    {{ in_array('view', $userPermissions) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="users_view">عرض</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox"
                                                       name="permissions[users][]" value="create" id="users_create"
                                                    {{ in_array('create', $userPermissions) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="users_create">إضافة</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox"
                                                       name="permissions[users][]" value="edit" id="users_edit"
                                                    {{ in_array('edit', $userPermissions) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="users_edit">تعديل</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox"
                                                       name="permissions[users][]" value="delete" id="users_delete"
                                                    {{ in_array('delete', $userPermissions) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="users_delete">حذف</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <hr>

                            <h5 class="mb-3">صلاحيات النظام</h5>
                            <p class="text-muted mb-4">صلاحيات إضافية للنظام</p>

                            <div class="row">
                                <div class="col-md-6 mb-4">
                                    <div class="card border">
                                        <div class="card-header bg-light">
                                            <h6 class="mb-0">
                                                <i class="fas fa-cogs text-secondary me-2"></i>
                                                صلاحيات النظام
                                            </h6>
                                        </div>
                                        <div class="card-body">
                                            @php
                                                $systemPermissions = app(\App\Http\Controllers\RoleController::class)->getRolePermissions($role)['system'] ?? [];
                                            @endphp
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox"
                                                       name="permissions[system][]" value="dashboard"
                                                       id="system_dashboard"
                                                    {{ in_array('dashboard', $systemPermissions) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="system_dashboard">لوحة
                                                    التحكم</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox"
                                                       name="permissions[system][]" value="reports" id="system_reports"
                                                    {{ in_array('reports', $systemPermissions) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="system_reports">التقارير</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox"
                                                       name="permissions[system][]" value="settings"
                                                       id="system_settings"
                                                    {{ in_array('settings', $systemPermissions) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="system_settings">الإعدادات</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox"
                                                       name="permissions[system][]" value="backup" id="system_backup"
                                                    {{ in_array('backup', $systemPermissions) ? 'checked' : '' }}>
                                                <label class="form-check-label" for="system_backup">النسخ
                                                    الاحتياطي</label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-save me-1"></i>
                                    حفظ التغييرات
                                </button>
                                <a href="{{ route('roles.index') }}" class="btn btn-secondary">
                                    <i class="fas fa-times me-1"></i>
                                    إلغاء
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Auto-hide alerts after 5 seconds
            const alerts = document.querySelectorAll('.alert');
            alerts.forEach(function (alert) {
                setTimeout(function () {
                    alert.style.transition = 'opacity 0.5s';
                    alert.style.opacity = '0';
                    setTimeout(function () {
                        alert.remove();
                    }, 500);
                }, 5000);
            });

            // Select all checkboxes for a model
            document.querySelectorAll('.select-all-model').forEach(function (checkbox) {
                checkbox.addEventListener('change', function () {
                    const model = this.dataset.model;
                    const modelCheckboxes = document.querySelectorAll(`input[name="permissions[${model}][]"]`);
                    modelCheckboxes.forEach(function (cb) {
                        cb.checked = checkbox.checked;
                    });
                });
            });
        });
    </script>
@endsection

@error('status')
<div class="invalid-feedback">{{ $message }}</div>
@enderror


<div class="col-md-6">
    <div class="mb-3">
        <label for="level" class="form-label">مستوى الصلاحية</label>
        <select class="form-select @error('level') is-invalid @enderror" id="level" name="level">
            <option value="">اختر المستوى</option>
            <option value="1" {{ old('level', $role->level) == '1' ? 'selected' : '' }}>مستوى 1 - أساسي</option>
            <option value="2" {{ old('level', $role->level) == '2' ? 'selected' : '' }}>مستوى 2 - متوسط</option>
            <option value="3" {{ old('level', $role->level) == '3' ? 'selected' : '' }}>مستوى 3 - متقدم</option>
            <option value="4" {{ old('level', $role->level) == '4' ? 'selected' : '' }}>مستوى 4 - إداري</option>
            <option value="5" {{ old('level', $role->level) == '5' ? 'selected' : '' }}>مستوى 5 - مدير عام</option>
        </select>
        @error('level')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>


<!-- Permissions Section -->
<div class="row">
    <div class="col-12">
        <h5 class="mb-3">الصلاحيات</h5>
        @if($role->name === 'admin')
            <div class="alert alert-info">
                <i class="fas fa-info-circle me-2"></i>
                دور المدير يملك جميع الصلاحيات تلقائياً ولا يمكن تعديلها.
            </div>
        @else
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <!-- Clients Permissions -->
                        <div class="col-md-3">
                            <h6 class="text-primary">إدارة العملاء</h6>
                            @php
                                $currentPermissions = old('permissions', $role->permissions ?? []);
                                if (is_string($currentPermissions)) {
                                    $currentPermissions = json_decode($currentPermissions, true) ?? [];
                                }
                            @endphp
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="permissions[]"
                                       value="clients.view" id="clients_view"
                                    {{ in_array('clients.view', $currentPermissions) ? 'checked' : '' }}>
                                <label class="form-check-label" for="clients_view">عرض العملاء</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="permissions[]"
                                       value="clients.create" id="clients_create"
                                    {{ in_array('clients.create', $currentPermissions) ? 'checked' : '' }}>
                                <label class="form-check-label" for="clients_create">إضافة عميل</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="permissions[]"
                                       value="clients.edit" id="clients_edit"
                                    {{ in_array('clients.edit', $currentPermissions) ? 'checked' : '' }}>
                                <label class="form-check-label" for="clients_edit">تعديل عميل</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="permissions[]"
                                       value="clients.delete" id="clients_delete"
                                    {{ in_array('clients.delete', $currentPermissions) ? 'checked' : '' }}>
                                <label class="form-check-label" for="clients_delete">حذف عميل</label>
                            </div>
                        </div>

                        <!-- Orders Permissions -->
                        <div class="col-md-3">
                            <h6 class="text-success">إدارة الطلبات</h6>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="permissions[]" value="orders.view"
                                       id="orders_view"
                                    {{ in_array('orders.view', $currentPermissions) ? 'checked' : '' }}>
                                <label class="form-check-label" for="orders_view">عرض الطلبات</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="permissions[]"
                                       value="orders.create" id="orders_create"
                                    {{ in_array('orders.create', $currentPermissions) ? 'checked' : '' }}>
                                <label class="form-check-label" for="orders_create">إضافة طلب</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="permissions[]" value="orders.edit"
                                       id="orders_edit"
                                    {{ in_array('orders.edit', $currentPermissions) ? 'checked' : '' }}>
                                <label class="form-check-label" for="orders_edit">تعديل طلب</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="permissions[]"
                                       value="orders.delete" id="orders_delete"
                                    {{ in_array('orders.delete', $currentPermissions) ? 'checked' : '' }}>
                                <label class="form-check-label" for="orders_delete">حذف طلب</label>
                            </div>
                        </div>

                        <!-- Purchases Permissions -->
                        <div class="col-md-3">
                            <h6 class="text-warning">إدارة المشتريات</h6>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="permissions[]"
                                       value="purchases.view" id="purchases_view"
                                    {{ in_array('purchases.view', $currentPermissions) ? 'checked' : '' }}>
                                <label class="form-check-label" for="purchases_view">عرض المشتريات</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="permissions[]"
                                       value="purchases.create" id="purchases_create"
                                    {{ in_array('purchases.create', $currentPermissions) ? 'checked' : '' }}>
                                <label class="form-check-label" for="purchases_create">إضافة مشترى</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="permissions[]"
                                       value="purchases.edit" id="purchases_edit"
                                    {{ in_array('purchases.edit', $currentPermissions) ? 'checked' : '' }}>
                                <label class="form-check-label" for="purchases_edit">تعديل مشترى</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="permissions[]"
                                       value="purchases.delete" id="purchases_delete"
                                    {{ in_array('purchases.delete', $currentPermissions) ? 'checked' : '' }}>
                                <label class="form-check-label" for="purchases_delete">حذف مشترى</label>
                            </div>
                        </div>

                        <!-- Expenses Permissions -->
                        <div class="col-md-3">
                            <h6 class="text-danger">إدارة المصروفات</h6>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="permissions[]"
                                       value="expenses.view" id="expenses_view"
                                    {{ in_array('expenses.view', $currentPermissions) ? 'checked' : '' }}>
                                <label class="form-check-label" for="expenses_view">عرض المصروفات</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="permissions[]"
                                       value="expenses.create" id="expenses_create"
                                    {{ in_array('expenses.create', $currentPermissions) ? 'checked' : '' }}>
                                <label class="form-check-label" for="expenses_create">إضافة مصروف</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="permissions[]"
                                       value="expenses.edit" id="expenses_edit"
                                    {{ in_array('expenses.edit', $currentPermissions) ? 'checked' : '' }}>
                                <label class="form-check-label" for="expenses_edit">تعديل مصروف</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="permissions[]"
                                       value="expenses.delete" id="expenses_delete"
                                    {{ in_array('expenses.delete', $currentPermissions) ? 'checked' : '' }}>
                                <label class="form-check-label" for="expenses_delete">حذف مصروف</label>
                            </div>
                        </div>
                    </div>

                    <hr>

                    <div class="row">
                        <!-- System Permissions -->
                        <div class="col-md-4">
                            <h6 class="text-info">إدارة النظام</h6>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="permissions[]"
                                       value="users.manage" id="users_manage"
                                    {{ in_array('users.manage', $currentPermissions) ? 'checked' : '' }}>
                                <label class="form-check-label" for="users_manage">إدارة المستخدمين</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="permissions[]"
                                       value="roles.manage" id="roles_manage"
                                    {{ in_array('roles.manage', $currentPermissions) ? 'checked' : '' }}>
                                <label class="form-check-label" for="roles_manage">إدارة الأدوار</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="permissions[]"
                                       value="settings.manage" id="settings_manage"
                                    {{ in_array('settings.manage', $currentPermissions) ? 'checked' : '' }}>
                                <label class="form-check-label" for="settings_manage">إدارة الإعدادات</label>
                            </div>
                        </div>

                        <!-- Reports Permissions -->
                        <div class="col-md-4">
                            <h6 class="text-secondary">التقارير</h6>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="permissions[]"
                                       value="reports.view" id="reports_view"
                                    {{ in_array('reports.view', $currentPermissions) ? 'checked' : '' }}>
                                <label class="form-check-label" for="reports_view">عرض التقارير</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="permissions[]"
                                       value="reports.export" id="reports_export"
                                    {{ in_array('reports.export', $currentPermissions) ? 'checked' : '' }}>
                                <label class="form-check-label" for="reports_export">تصدير التقارير</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="permissions[]"
                                       value="analytics.view" id="analytics_view"
                                    {{ in_array('analytics.view', $currentPermissions) ? 'checked' : '' }}>
                                <label class="form-check-label" for="analytics_view">عرض الإحصائيات</label>
                            </div>
                        </div>

                        <!-- Quick Actions -->
                        <div class="col-md-4">
                            <h6 class="text-dark">إجراءات سريعة</h6>
                            <div class="mb-2">
                                <button type="button" class="btn btn-sm btn-outline-success"
                                        onclick="selectAllPermissions()">
                                    <i class="fas fa-check-double me-1"></i>
                                    تحديد الكل
                                </button>
                            </div>
                            <div class="mb-2">
                                <button type="button" class="btn btn-sm btn-outline-warning"
                                        onclick="unselectAllPermissions()">
                                    <i class="fas fa-times me-1"></i>
                                    إلغاء التحديد
                                </button>
                            </div>
                            <div class="mb-2">
                                <button type="button" class="btn btn-sm btn-outline-info"
                                        onclick="selectBasicPermissions()">
                                    <i class="fas fa-user me-1"></i>
                                    صلاحيات أساسية
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>

<div class="d-flex justify-content-end gap-2 mt-4">
    <a href="{{ route('roles.show', $role) }}" class="btn btn-secondary">إلغاء</a>
    <button type="submit" class="btn btn-primary">
        <i class="fas fa-save me-1"></i>
        حفظ التغييرات
    </button>
</div>


@endsection

@push('scripts')
    <script>
        function selectAllPermissions() {
            const checkboxes = document.querySelectorAll('input[name="permissions[]"]');
            checkboxes.forEach(checkbox => checkbox.checked = true);
        }

        function unselectAllPermissions() {
            const checkboxes = document.querySelectorAll('input[name="permissions[]"]');
            checkboxes.forEach(checkbox => checkbox.checked = false);
        }

        function selectBasicPermissions() {
            unselectAllPermissions();
            const basicPermissions = ['clients.view', 'orders.view', 'purchases.view', 'expenses.view'];
            basicPermissions.forEach(permission => {
                const checkbox = document.getElementById(permission.replace('.', '_'));
                if (checkbox) checkbox.checked = true;
            });
        }
    </script>
@endpush
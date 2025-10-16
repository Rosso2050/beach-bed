@extends('layouts.app')

@section('title', 'إضافة دور جديد')

@section('page-header')
    <div class="page-title">
        <h1><i class="fas fa-plus-circle"></i> إضافة دور جديد</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" style="color: rgba(255,255,255,0.8);">الرئيسية</a></li>
                <li class="breadcrumb-item"><a href="{{ route('roles.index') }}" style="color: rgba(255,255,255,0.8);">الأدوار</a></li>
                <li class="breadcrumb-item active" aria-current="page">إضافة دور جديد</li>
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
                    <h2 class="page-title">إضافة دور جديد</h2>
                    <a href="{{ route('roles.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-right me-1"></i>
                        العودة للقائمة
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('roles.store') }}" method="POST">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="name" class="form-label">اسم الدور <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                           id="name" name="name" value="{{ old('name') }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted">مثال: manager, employee, supervisor</small>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="display_name" class="form-label">الاسم المعروض</label>
                                    <input type="text" class="form-control @error('display_name') is-invalid @enderror" 
                                           id="display_name" name="display_name" value="{{ old('display_name') }}">
                                    @error('display_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="text-muted">مثال: مدير، موظف، مشرف</small>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <div class="mb-3">
                                    <label for="description" class="form-label">الوصف</label>
                                    <textarea class="form-control @error('description') is-invalid @enderror" 
                                              id="description" name="description" rows="3">{{ old('description') }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="status" class="form-label">الحالة <span class="text-danger">*</span></label>
                                    <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                                        <option value="active" {{ old('status', 'active') == 'active' ? 'selected' : '' }}>نشط</option>
                                        <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>غير نشط</option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="level" class="form-label">مستوى الصلاحية</label>
                                    <select class="form-select @error('level') is-invalid @enderror" id="level" name="level">
                                        <option value="">اختر المستوى</option>
                                        <option value="1" {{ old('level') == '1' ? 'selected' : '' }}>مستوى 1 - أساسي</option>
                                        <option value="2" {{ old('level') == '2' ? 'selected' : '' }}>مستوى 2 - متوسط</option>
                                        <option value="3" {{ old('level') == '3' ? 'selected' : '' }}>مستوى 3 - متقدم</option>
                                        <option value="4" {{ old('level') == '4' ? 'selected' : '' }}>مستوى 4 - إداري</option>
                                        <option value="5" {{ old('level') == '5' ? 'selected' : '' }}>مستوى 5 - مدير عام</option>
                                    </select>
                                    @error('level')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Permissions Section -->
                        <div class="row">
                            <div class="col-12">
                                <h5 class="mb-3">الصلاحيات</h5>
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row">
                                            <!-- Clients Permissions -->
                                            <div class="col-md-3">
                                                <h6 class="text-primary">إدارة العملاء</h6>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="permissions[]" value="clients.view" id="clients_view">
                                                    <label class="form-check-label" for="clients_view">عرض العملاء</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="permissions[]" value="clients.create" id="clients_create">
                                                    <label class="form-check-label" for="clients_create">إضافة عميل</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="permissions[]" value="clients.edit" id="clients_edit">
                                                    <label class="form-check-label" for="clients_edit">تعديل عميل</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="permissions[]" value="clients.delete" id="clients_delete">
                                                    <label class="form-check-label" for="clients_delete">حذف عميل</label>
                                                </div>
                                            </div>

                                            <!-- Orders Permissions -->
                                            <div class="col-md-3">
                                                <h6 class="text-success">إدارة الطلبات</h6>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="permissions[]" value="orders.view" id="orders_view">
                                                    <label class="form-check-label" for="orders_view">عرض الطلبات</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="permissions[]" value="orders.create" id="orders_create">
                                                    <label class="form-check-label" for="orders_create">إضافة طلب</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="permissions[]" value="orders.edit" id="orders_edit">
                                                    <label class="form-check-label" for="orders_edit">تعديل طلب</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="permissions[]" value="orders.delete" id="orders_delete">
                                                    <label class="form-check-label" for="orders_delete">حذف طلب</label>
                                                </div>
                                            </div>

                                            <!-- Purchases Permissions -->
                                            <div class="col-md-3">
                                                <h6 class="text-warning">إدارة المشتريات</h6>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="permissions[]" value="purchases.view" id="purchases_view">
                                                    <label class="form-check-label" for="purchases_view">عرض المشتريات</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="permissions[]" value="purchases.create" id="purchases_create">
                                                    <label class="form-check-label" for="purchases_create">إضافة مشترى</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="permissions[]" value="purchases.edit" id="purchases_edit">
                                                    <label class="form-check-label" for="purchases_edit">تعديل مشترى</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="permissions[]" value="purchases.delete" id="purchases_delete">
                                                    <label class="form-check-label" for="purchases_delete">حذف مشترى</label>
                                                </div>
                                            </div>

                                            <!-- Expenses Permissions -->
                                            <div class="col-md-3">
                                                <h6 class="text-danger">إدارة المصروفات</h6>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="permissions[]" value="expenses.view" id="expenses_view">
                                                    <label class="form-check-label" for="expenses_view">عرض المصروفات</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="permissions[]" value="expenses.create" id="expenses_create">
                                                    <label class="form-check-label" for="expenses_create">إضافة مصروف</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="permissions[]" value="expenses.edit" id="expenses_edit">
                                                    <label class="form-check-label" for="expenses_edit">تعديل مصروف</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="permissions[]" value="expenses.delete" id="expenses_delete">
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
                                                    <input class="form-check-input" type="checkbox" name="permissions[]" value="users.manage" id="users_manage">
                                                    <label class="form-check-label" for="users_manage">إدارة المستخدمين</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="permissions[]" value="roles.manage" id="roles_manage">
                                                    <label class="form-check-label" for="roles_manage">إدارة الأدوار</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="permissions[]" value="settings.manage" id="settings_manage">
                                                    <label class="form-check-label" for="settings_manage">إدارة الإعدادات</label>
                                                </div>
                                            </div>

                                            <!-- Reports Permissions -->
                                            <div class="col-md-4">
                                                <h6 class="text-secondary">التقارير</h6>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="permissions[]" value="reports.view" id="reports_view">
                                                    <label class="form-check-label" for="reports_view">عرض التقارير</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="permissions[]" value="reports.export" id="reports_export">
                                                    <label class="form-check-label" for="reports_export">تصدير التقارير</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="permissions[]" value="analytics.view" id="analytics_view">
                                                    <label class="form-check-label" for="analytics_view">عرض الإحصائيات</label>
                                                </div>
                                            </div>

                                            <!-- Quick Actions -->
                                            <div class="col-md-4">
                                                <h6 class="text-dark">إجراءات سريعة</h6>
                                                <div class="mb-2">
                                                    <button type="button" class="btn btn-sm btn-outline-success" onclick="selectAllPermissions()">
                                                        <i class="fas fa-check-double me-1"></i>
                                                        تحديد الكل
                                                    </button>
                                                </div>
                                                <div class="mb-2">
                                                    <button type="button" class="btn btn-sm btn-outline-warning" onclick="unselectAllPermissions()">
                                                        <i class="fas fa-times me-1"></i>
                                                        إلغاء التحديد
                                                    </button>
                                                </div>
                                                <div class="mb-2">
                                                    <button type="button" class="btn btn-sm btn-outline-info" onclick="selectBasicPermissions()">
                                                        <i class="fas fa-user me-1"></i>
                                                        صلاحيات أساسية
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2 mt-4">
                            <a href="{{ route('roles.index') }}" class="btn btn-secondary">إلغاء</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i>
                                حفظ الدور
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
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

    // Auto-generate display name from name
    document.getElementById('name').addEventListener('input', function() {
        const name = this.value;
        const displayNameField = document.getElementById('display_name');
        
        if (!displayNameField.value) {
            const translations = {
                'manager': 'مدير',
                'employee': 'موظف',
                'supervisor': 'مشرف',
                'admin': 'مدير النظام',
                'accountant': 'محاسب',
                'sales': 'مبيعات'
            };
            
            displayNameField.value = translations[name] || name;
        }
    });
</script>
@endpush
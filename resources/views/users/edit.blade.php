@extends('layouts.app')

@section('title', 'تعديل المستخدم - نظام إدارة الشركة')

@section('page-header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="h3 mb-0">تعديل المستخدم</h1>
            <p class="text-muted mb-0">تحديث معلومات المستخدم: {{ $user->name }}</p>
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
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header bg-white">
                    <h5 class="mb-0">معلومات المستخدم</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('users.update', $user) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <!-- Name -->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="name" class="form-label">الاسم الكامل <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                           id="name" name="name" value="{{ old('name', $user->name) }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Email -->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="email" class="form-label">البريد الإلكتروني <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                           id="email" name="email" value="{{ old('email', $user->email) }}" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <!-- Password -->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="password" class="form-label">كلمة المرور الجديدة</label>
                                    <div class="input-group">
                                        <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                               id="password" name="password">
                                        <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                    <div class="form-text">اتركه فارغاً إذا كنت لا تريد تغيير كلمة المرور</div>
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Password Confirmation -->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="password_confirmation" class="form-label">تأكيد كلمة المرور الجديدة</label>
                                    <div class="input-group">
                                        <input type="password" class="form-control @error('password_confirmation') is-invalid @enderror" 
                                               id="password_confirmation" name="password_confirmation">
                                        <button class="btn btn-outline-secondary" type="button" id="togglePasswordConfirmation">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                    @error('password_confirmation')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <!-- Role -->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="role" class="form-label">الدور <span class="text-danger">*</span></label>
                                    <select class="form-select @error('role') is-invalid @enderror" id="role" name="role" required
                                            {{ $user->id === auth()->id() ? 'disabled' : '' }}>
                                        <option value="">اختر الدور</option>
                                        @foreach(\App\Models\User::ROLES as $key => $value)
                                            <option value="{{ $key }}" {{ old('role', $user->role) == $key ? 'selected' : '' }}>{{ $value }}</option>
                                        @endforeach
                                    </select>
                                    @if($user->id === auth()->id())
                                        <div class="form-text text-warning">لا يمكنك تغيير دورك الخاص</div>
                                        <input type="hidden" name="role" value="{{ $user->role }}">
                                    @endif
                                    @error('role')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Phone -->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="phone" class="form-label">رقم الهاتف</label>
                                    <input type="tel" class="form-control @error('phone') is-invalid @enderror" 
                                           id="phone" name="phone" value="{{ old('phone', $user->phone) }}" placeholder="مثال: +966501234567">
                                    @error('phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Active Status -->
                        <div class="row">
                            <div class="col-12">
                                <div class="mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active" 
                                               value="1" {{ old('is_active', $user->is_active) ? 'checked' : '' }}
                                               {{ $user->id === auth()->id() ? 'disabled' : '' }}>
                                        <label class="form-check-label" for="is_active">
                                            تفعيل المستخدم
                                        </label>
                                    </div>
                                    @if($user->id === auth()->id())
                                        <div class="form-text text-warning">لا يمكنك إلغاء تفعيل حسابك الخاص</div>
                                        <input type="hidden" name="is_active" value="1">
                                    @else
                                        <div class="form-text">المستخدمون غير المفعلين لا يمكنهم تسجيل الدخول للنظام</div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Role Description -->
                        <div class="row">
                            <div class="col-12">
                                <div class="alert alert-info" id="roleDescription" style="display: none;">
                                    <h6 class="alert-heading">صلاحيات الدور:</h6>
                                    <p class="mb-0" id="roleDescriptionText"></p>
                                </div>
                            </div>
                        </div>

                        <!-- User Info -->
                        <div class="row">
                            <div class="col-12">
                                <div class="alert alert-light">
                                    <h6 class="alert-heading">معلومات إضافية:</h6>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <small class="text-muted">تاريخ الإنشاء:</small>
                                            <div>{{ $user->created_at->format('Y-m-d H:i') }}</div>
                                        </div>
                                        <div class="col-md-6">
                                            <small class="text-muted">آخر تحديث:</small>
                                            <div>{{ $user->updated_at->format('Y-m-d H:i') }}</div>
                                        </div>
                                    </div>
                                    @if($user->orders_count > 0)
                                        <div class="mt-2">
                                            <small class="text-muted">عدد الطلبات المرتبطة:</small>
                                            <span class="badge bg-info">{{ $user->orders_count }}</span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="row">
                            <div class="col-12">
                                <div class="d-flex justify-content-end gap-2">
                                    <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">
                                        <i class="fas fa-times me-2"></i>
                                        إلغاء
                                    </a>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-save me-2"></i>
                                        حفظ التغييرات
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Password visibility toggle
    document.getElementById('togglePassword').addEventListener('click', function() {
        const password = document.getElementById('password');
        const icon = this.querySelector('i');
        
        if (password.type === 'password') {
            password.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            password.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    });

    document.getElementById('togglePasswordConfirmation').addEventListener('click', function() {
        const password = document.getElementById('password_confirmation');
        const icon = this.querySelector('i');
        
        if (password.type === 'password') {
            password.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            password.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    });

    // Role description
    const roleDescriptions = {
        'admin': 'المدير له صلاحية كاملة على النظام بما في ذلك إدارة المستخدمين والتقارير والإعدادات.',
        'accountant': 'المحاسب يمكنه إدارة المالية والمشتريات والمصروفات وعرض التقارير المالية.',
        'sales_rep': 'مندوب المبيعات يمكنه إدارة العملاء والطلبات المخصصة له فقط.',
        'employee': 'الموظف له صلاحيات محدودة لعرض البيانات الأساسية فقط.'
    };

    const roleSelect = document.getElementById('role');
    
    function updateRoleDescription() {
        const selectedRole = roleSelect.value;
        const descriptionDiv = document.getElementById('roleDescription');
        const descriptionText = document.getElementById('roleDescriptionText');

        if (selectedRole && roleDescriptions[selectedRole]) {
            descriptionText.textContent = roleDescriptions[selectedRole];
            descriptionDiv.style.display = 'block';
        } else {
            descriptionDiv.style.display = 'none';
        }
    }

    // Show description for current role on load
    updateRoleDescription();
    
    roleSelect.addEventListener('change', updateRoleDescription);

    // Password strength indicator
    document.getElementById('password').addEventListener('input', function() {
        const password = this.value;
        let strengthIndicator = document.getElementById('passwordStrength');
        
        if (!strengthIndicator && password.length > 0) {
            strengthIndicator = document.createElement('div');
            strengthIndicator.id = 'passwordStrength';
            strengthIndicator.className = 'form-text';
            this.parentNode.parentNode.appendChild(strengthIndicator);
        }
        
        if (password.length === 0) {
            if (strengthIndicator) {
                strengthIndicator.remove();
            }
            return;
        }
        
        const strength = calculatePasswordStrength(password);
        
        if (strength < 2) {
            strengthIndicator.textContent = 'كلمة مرور ضعيفة';
            strengthIndicator.className = 'form-text text-danger';
        } else if (strength < 4) {
            strengthIndicator.textContent = 'كلمة مرور متوسطة';
            strengthIndicator.className = 'form-text text-warning';
        } else {
            strengthIndicator.textContent = 'كلمة مرور قوية';
            strengthIndicator.className = 'form-text text-success';
        }
    });

    function calculatePasswordStrength(password) {
        let strength = 0;
        
        if (password.length >= 8) strength++;
        if (/[a-z]/.test(password)) strength++;
        if (/[A-Z]/.test(password)) strength++;
        if (/[0-9]/.test(password)) strength++;
        if (/[^A-Za-z0-9]/.test(password)) strength++;
        
        return strength;
    }
});
</script>
@endpush
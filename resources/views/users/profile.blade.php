@extends('layouts.app')

@section('title', 'الملف الشخصي - نظام إدارة الشركة')

@section('page-header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="h3 mb-0">الملف الشخصي</h1>
            <p class="text-muted mb-0">عرض وتحديث معلوماتك الشخصية</p>
        </div>
    </div>
@endsection

@section('content')
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <!-- Profile Information Card -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-user me-2"></i>
                        معلومات الحساب
                    </h6>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('profile.update') }}">
                        @csrf
                        @method('PUT')

                        <!-- Name -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label">الاسم <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                       id="name" name="name" value="{{ old('name', $user->name) }}" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="email" class="form-label">البريد الإلكتروني <span class="text-danger">*</span></label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                       id="email" name="email" value="{{ old('email', $user->email) }}" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- Phone -->
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="phone" class="form-label">رقم الهاتف</label>
                                <input type="text" class="form-control @error('phone') is-invalid @enderror" 
                                       id="phone" name="phone" value="{{ old('phone', $user->phone) }}">
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">الدور</label>
                                <input type="text" class="form-control" value="{{ $user->getRoleDisplayName() }}" readonly>
                                <small class="form-text text-muted">لا يمكن تغيير الدور من هنا</small>
                            </div>
                        </div>

                        <hr class="my-4">

                        <!-- Password Change Section -->
                        <h6 class="text-primary mb-3">
                            <i class="fas fa-lock me-2"></i>
                            تغيير كلمة المرور
                        </h6>
                        <p class="text-muted small mb-3">اتركها فارغة إذا كنت لا تريد تغيير كلمة المرور</p>

                        <div class="row mb-3">
                            <div class="col-md-12">
                                <label for="current_password" class="form-label">كلمة المرور الحالية</label>
                                <input type="password" class="form-control @error('current_password') is-invalid @enderror" 
                                       id="current_password" name="current_password">
                                @error('current_password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="password" class="form-label">كلمة المرور الجديدة</label>
                                <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                       id="password" name="password">
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="password_confirmation" class="form-label">تأكيد كلمة المرور الجديدة</label>
                                <input type="password" class="form-control" 
                                       id="password_confirmation" name="password_confirmation">
                            </div>
                        </div>

                        <!-- Submit Button -->
                        <div class="d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>
                                حفظ التغييرات
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Account Information Card -->
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-info-circle me-2"></i>
                        معلومات الحساب
                    </h6>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>تاريخ إنشاء الحساب:</strong></p>
                            <p class="text-muted">{{ $user->created_at->format('Y/m/d H:i') }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>آخر تحديث:</strong></p>
                            <p class="text-muted">{{ $user->updated_at->format('Y/m/d H:i') }}</p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>حالة الحساب:</strong></p>
                            <span class="badge bg-{{ $user->is_active ? 'success' : 'danger' }}">
                                {{ $user->is_active ? 'نشط' : 'غير نشط' }}
                            </span>
                        </div>
                        <div class="col-md-6">
                            <p><strong>وصف الدور:</strong></p>
                            <p class="text-muted small">{{ $user->getRoleDescription() }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Show/hide password confirmation based on new password input
    const passwordInput = document.getElementById('password');
    const currentPasswordInput = document.getElementById('current_password');
    const confirmPasswordInput = document.getElementById('password_confirmation');
    
    passwordInput.addEventListener('input', function() {
        if (this.value) {
            currentPasswordInput.required = true;
            confirmPasswordInput.required = true;
        } else {
            currentPasswordInput.required = false;
            confirmPasswordInput.required = false;
            currentPasswordInput.value = '';
            confirmPasswordInput.value = '';
        }
    });
});
</script>
@endpush
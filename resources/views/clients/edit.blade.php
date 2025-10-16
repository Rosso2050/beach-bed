@extends('layouts.app')

@section('title', 'تعديل العميل - نظام إدارة الشركة')

@section('page-header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="h3 mb-0">تعديل العميل: {{ $client->name }}</h1>
            <p class="text-muted mb-0">تعديل بيانات العميل</p>
        </div>
        <div>
            <a href="{{ route('clients.show', $client) }}" class="btn btn-info me-2">
                <i class="fas fa-eye me-2"></i>
                عرض العميل
            </a>
            <a href="{{ route('clients.index') }}" class="btn btn-secondary">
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
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">تعديل بيانات العميل</h6>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('clients.update', $client) }}">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <!-- Client Name -->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="name" class="form-label">اسم العميل <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror"
                                           id="name" name="name" value="{{ old('name', $client->name) }}" required autofocus>
                                    @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Client Type -->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="client_type" class="form-label">نوع العميل <span class="text-danger">*</span></label>
                                    <select class="form-select @error('client_type') is-invalid @enderror" id="client_type" name="client_type" required>
                                        <option value="individual" {{ old('client_type', $client->client_type) == 'individual' ? 'selected' : '' }}>فرد</option>
                                        <option value="company" {{ old('client_type', $client->client_type) == 'company' ? 'selected' : '' }}>شركة</option>
                                    </select>
                                    @error('client_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <!-- Phone -->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="phone" class="form-label">رقم الهاتف <span class="text-danger">*</span></label>
                                    <input type="tel" class="form-control @error('phone') is-invalid @enderror"
                                           id="phone" name="phone" value="{{ old('phone', $client->phone) }}" required>
                                    @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Email -->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="email" class="form-label">البريد الإلكتروني</label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror"
                                           id="email" name="email" value="{{ old('email', $client->email) }}">
                                    @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Address -->
                        <div class="mb-3">
                            <label for="address" class="form-label">العنوان</label>
                            <textarea class="form-control @error('address') is-invalid @enderror"
                                      id="address" name="address" rows="3">{{ old('address', $client->address) }}</textarea>
                            @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Notes -->
                        <div class="mb-3">
                            <label for="notes" class="form-label">ملاحظات</label>
                            <textarea class="form-control @error('notes') is-invalid @enderror"
                                      id="notes" name="notes" rows="3">{{ old('notes', $client->notes) }}</textarea>
                            @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Status -->
                        <div class="mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1"
                                    {{ old('is_active', $client->is_active) ? 'checked' : '' }}>
                                <label class="form-check-label" for="is_active">
                                    العميل نشط
                                </label>
                            </div>
                            <small class="text-muted">إلغاء التفعيل يمنع إنشاء طلبات جديدة لهذا العميل</small>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('clients.show', $client) }}" class="btn btn-secondary">
                                <i class="fas fa-times me-2"></i>
                                إلغاء
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>
                                حفظ التعديلات
                            </button>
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
            // Phone number formatting
            const phoneInput = document.getElementById('phone');
            phoneInput.addEventListener('input', function() {
                // Remove non-numeric characters
                let value = this.value.replace(/\D/g, '');

                // Limit to 11 digits for Egyptian numbers
                if (value.length > 11) {
                    value = value.substring(0, 11);
                }

                this.value = value;
            });

            // Client type change handler
            const clientTypeSelect = document.getElementById('client_type');
            const nameInput = document.getElementById('name');

            clientTypeSelect.addEventListener('change', function() {
                if (this.value === 'company') {
                    nameInput.placeholder = 'اسم الشركة';
                } else {
                    nameInput.placeholder = 'اسم العميل';
                }
            });
        });
    </script>
@endpush

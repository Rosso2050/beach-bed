@extends('layouts.app')

@section('title', 'إضافة دفعة جديدة - نظام إدارة الشركة')

@section('page-header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="h3 mb-0">إضافة دفعة جديدة</h1>
            <p class="text-muted mb-0">الطلب {{ $order->order_number }} - {{ $order->client->name }}</p>
        </div>
        <div>
            <a href="{{ route('orders.show', $order) }}" class="btn btn-secondary">
                <i class="fas fa-arrow-right me-2"></i>
                العودة للطلب
            </a>
        </div>
    </div>
@endsection

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">تفاصيل الدفعة</h6>
                </div>
                <div class="card-body">
                    <!-- Order Summary -->
                    <div class="row mb-4 p-3 bg-light rounded">
                        <div class="col-md-3">
                            <h6 class="text-muted">إجمالي الطلب</h6>
                            <p class="h5 text-primary">{{ number_format($order->total_amount, 2) }} ج.م</p>
                        </div>
                        <div class="col-md-3">
                            <h6 class="text-muted">المدفوع</h6>
                            <p class="h5 text-success">{{ number_format($order->paid_amount, 2) }} ج.م</p>
                        </div>
                        <div class="col-md-3">
                            <h6 class="text-muted">المتبقي</h6>
                            <p class="h5 text-danger">{{ number_format($order->outstanding_amount, 2) }} ج.م</p>
                        </div>
                        <div class="col-md-3">
                            <h6 class="text-muted">العربون</h6>
                            <p class="h5 text-info">{{ number_format($order->deposit_amount, 2) }} ج.م</p>
                        </div>
                    </div>

                    <form action="{{ route('payments.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="order_id" value="{{ $order->id }}">

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="amount" class="form-label">مبلغ الدفعة <span class="text-danger">*</span></label>
                                <input type="number" step="0.01" class="form-control @error('amount') is-invalid @enderror" 
                                       id="amount" name="amount" value="{{ old('amount') }}" 
                                       max="{{ $order->outstanding_amount }}" required>
                                @error('amount')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted">الحد الأقصى: {{ number_format($order->outstanding_amount, 2) }} ج.م</small>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="payment_type" class="form-label">نوع الدفعة <span class="text-danger">*</span></label>
                                <select class="form-select @error('payment_type') is-invalid @enderror" 
                                        id="payment_type" name="payment_type" required>
                                    <option value="">اختر نوع الدفعة</option>
                                    <option value="deposit" {{ old('payment_type') == 'deposit' ? 'selected' : '' }}>عربون</option>
                                    <option value="partial" {{ old('payment_type') == 'partial' ? 'selected' : '' }}>دفعة جزئية</option>
                                    <option value="full" {{ old('payment_type') == 'full' ? 'selected' : '' }}>دفعة كاملة</option>
                                </select>
                                @error('payment_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="payment_method" class="form-label">طريقة الدفع <span class="text-danger">*</span></label>
                                <select class="form-select @error('payment_method') is-invalid @enderror" 
                                        id="payment_method" name="payment_method" required>
                                    <option value="">اختر طريقة الدفع</option>
                                    <option value="cash" {{ old('payment_method') == 'cash' ? 'selected' : '' }}>نقدي</option>
                                    <option value="bank_transfer" {{ old('payment_method') == 'bank_transfer' ? 'selected' : '' }}>تحويل بنكي</option>
                                    <option value="check" {{ old('payment_method') == 'check' ? 'selected' : '' }}>شيك</option>
                                    <option value="credit_card" {{ old('payment_method') == 'credit_card' ? 'selected' : '' }}>بطاقة ائتمان</option>
                                </select>
                                @error('payment_method')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="payment_date" class="form-label">تاريخ الدفع <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('payment_date') is-invalid @enderror" 
                                       id="payment_date" name="payment_date" 
                                       value="{{ old('payment_date', date('Y-m-d')) }}" required>
                                @error('payment_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="notes" class="form-label">ملاحظات</label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" 
                                      id="notes" name="notes" rows="3">{{ old('notes') }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-end">
                            <a href="{{ route('orders.show', $order) }}" class="btn btn-secondary me-2">إلغاء</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>
                                حفظ الدفعة
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const amountInput = document.getElementById('amount');
    const paymentTypeSelect = document.getElementById('payment_type');
    const outstandingAmount = {{ $order->outstanding_amount }};
    
    // Auto-select full payment if amount equals outstanding amount
    amountInput.addEventListener('input', function() {
        const amount = parseFloat(this.value);
        if (amount === outstandingAmount) {
            paymentTypeSelect.value = 'full';
        } else if (amount > 0 && amount < outstandingAmount) {
            paymentTypeSelect.value = 'partial';
        }
    });
    
    // Set max amount when full payment is selected
    paymentTypeSelect.addEventListener('change', function() {
        if (this.value === 'full') {
            amountInput.value = outstandingAmount.toFixed(2);
        }
    });
});
</script>
@endsection
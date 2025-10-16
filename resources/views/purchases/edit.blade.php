@extends('layouts.app')

@section('title', 'تعديل المشترى')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h2 class="page-title">تعديل المشترى #{{ $purchase->id }}</h2>
                    <div class="d-flex gap-2">
                        <a href="{{ route('purchases.show', $purchase) }}" class="btn btn-info">
                            <i class="fas fa-eye me-1"></i>
                            عرض
                        </a>
                        <a href="{{ route('purchases.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-right me-1"></i>
                            العودة للقائمة
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('purchases.update', $purchase) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="supplier_name" class="form-label">اسم المورد <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('supplier_name') is-invalid @enderror" 
                                           id="supplier_name" name="supplier_name" value="{{ old('supplier_name', $purchase->supplier_name) }}" required>
                                    @error('supplier_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="material_type" class="form-label">نوع المادة <span class="text-danger">*</span></label>
                                    <select class="form-select @error('material_type') is-invalid @enderror" id="material_type" name="material_type" required>
                                        <option value="">اختر نوع المادة</option>
                                        @foreach(\App\Models\Purchase::MATERIAL_TYPES as $key => $value)
                                            <option value="{{ $key }}" {{ old('material_type', $purchase->material_type) == $key ? 'selected' : '' }}>{{ $value }}</option>
                                        @endforeach
                                    </select>
                                    @error('material_type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="quantity" class="form-label">الكمية <span class="text-danger">*</span></label>
                                    <input type="number" step="0.01" class="form-control @error('quantity') is-invalid @enderror" 
                                           id="quantity" name="quantity" value="{{ old('quantity', $purchase->quantity) }}" required>
                                    @error('quantity')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="unit_price" class="form-label">سعر الوحدة <span class="text-danger">*</span></label>
                                    <input type="number" step="0.01" class="form-control @error('unit_price') is-invalid @enderror" 
                                           id="unit_price" name="unit_price" value="{{ old('unit_price', $purchase->unit_price) }}" required>
                                    @error('unit_price')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="total_cost" class="form-label">التكلفة الإجمالية</label>
                                    <input type="number" step="0.01" class="form-control" 
                                           id="total_cost" name="total_cost" value="{{ old('total_cost', $purchase->total_cost) }}" readonly>
                                    <small class="text-muted">سيتم حسابها تلقائياً</small>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="order_id" class="form-label">الطلب المرتبط</label>
                                    <select class="form-select @error('order_id') is-invalid @enderror" id="order_id" name="order_id">
                                        <option value="">اختر الطلب (اختياري)</option>
                                        <!-- Orders will be loaded dynamically -->
                                    </select>
                                    @error('order_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="status" class="form-label">الحالة <span class="text-danger">*</span></label>
                                    <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                                        @foreach(\App\Models\Purchase::STATUSES as $key => $value)
                                            <option value="{{ $key }}" {{ old('status', $purchase->status) == $key ? 'selected' : '' }}>{{ $value }}</option>
                                        @endforeach
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="purchase_date" class="form-label">تاريخ الشراء <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control @error('purchase_date') is-invalid @enderror" 
                                           id="purchase_date" name="purchase_date" value="{{ old('purchase_date', $purchase->purchase_date?->format('Y-m-d')) }}" required>
                                    @error('purchase_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="delivery_date" class="form-label">تاريخ التسليم المتوقع</label>
                                    <input type="date" class="form-control @error('delivery_date') is-invalid @enderror" 
                                           id="delivery_date" name="delivery_date" value="{{ old('delivery_date', $purchase->delivery_date?->format('Y-m-d')) }}">
                                    @error('delivery_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <div class="mb-3">
                                    <label for="notes" class="form-label">ملاحظات</label>
                                    <textarea class="form-control @error('notes') is-invalid @enderror" 
                                              id="notes" name="notes" rows="3">{{ old('notes', $purchase->notes) }}</textarea>
                                    @error('notes')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('purchases.show', $purchase) }}" class="btn btn-secondary">إلغاء</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i>
                                حفظ التغييرات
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
    document.addEventListener('DOMContentLoaded', function() {
        const quantityInput = document.getElementById('quantity');
        const unitPriceInput = document.getElementById('unit_price');
        const totalCostInput = document.getElementById('total_cost');

        // Calculate total cost automatically
        function calculateTotal() {
            const quantity = parseFloat(quantityInput.value) || 0;
            const unitPrice = parseFloat(unitPriceInput.value) || 0;
            const total = quantity * unitPrice;
            totalCostInput.value = total.toFixed(2);
        }

        quantityInput.addEventListener('input', calculateTotal);
        unitPriceInput.addEventListener('input', calculateTotal);

        // Load orders
        fetch('/lookups/orders')
            .then(response => response.json())
            .then(data => {
                const orderSelect = document.getElementById('order_id');
                const currentOrderId = {{ $purchase->order_id ?? 'null' }};
                
                data.forEach(order => {
                    const option = document.createElement('option');
                    option.value = order.id;
                    option.textContent = `${order.order_number} - ${order.client.name}`;
                    if (order.id === currentOrderId) {
                        option.selected = true;
                    }
                    orderSelect.appendChild(option);
                });
            })
            .catch(error => console.error('Error loading orders:', error));
    });
</script>
@endpush
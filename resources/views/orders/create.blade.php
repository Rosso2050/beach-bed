@extends('layouts.app')

@section('title', 'إضافة طلب جديد - نظام إدارة الشركة')

@section('page-header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="h3 mb-0">إضافة طلب جديد</h1>
            <p class="text-muted mb-0">إنشاء طلب جديد للعميل</p>
        </div>
        <div>
            <a href="{{ route('orders.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-right me-2"></i>
                العودة للقائمة
            </a>
        </div>
    </div>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">بيانات الطلب</h6>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('orders.store') }}" id="orderForm">
                        @csrf

                        <div class="row">
                            <!-- Client Selection -->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="client_id" class="form-label">العميل <span class="text-danger">*</span></label>
                                    <select class="form-select @error('client_id') is-invalid @enderror" id="client_id" name="client_id" required>
                                        <option value="">اختر العميل</option>
                                        @foreach($clients as $client)
                                            <option value="{{ $client->id }}" {{ old('client_id') == $client->id ? 'selected' : '' }}>
                                                {{ $client->name }} - {{ $client->phone }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('client_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Sales Rep Selection -->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="sales_rep_id" class="form-label">مندوب المبيعات <span class="text-danger">*</span></label>
                                    <select class="form-select @error('sales_rep_id') is-invalid @enderror" id="sales_rep_id" name="sales_rep_id" required>
                                        <option value="">اختر مندوب المبيعات</option>
                                        @foreach($sales_reps as $rep)
                                            <option value="{{ $rep->id }}" {{ old('sales_rep_id', auth()->user()->hasRole('sales_rep') ? auth()->user()->id : '') == $rep->id ? 'selected' : '' }}>
                                                {{ $rep->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('sales_rep_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <!-- Delivery Date -->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="delivery_date" class="form-label">تاريخ التسليم المتوقع</label>
                                    <input type="date" class="form-control @error('delivery_date') is-invalid @enderror"
                                           id="delivery_date" name="delivery_date" value="{{ old('delivery_date') }}"
                                           min="{{ date('Y-m-d', strtotime('+1 day')) }}">
                                    @error('delivery_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Deposit Amount -->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="deposit_amount" class="form-label">مقدم العربون (ج.م)</label>
                                    <input type="number" class="form-control @error('deposit_amount') is-invalid @enderror"
                                           id="deposit_amount" name="deposit_amount" value="{{ old('deposit_amount', 0) }}"
                                           min="0" step="0.01">
                                    @error('deposit_amount')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Notes -->
                        <div class="mb-4">
                            <label for="notes" class="form-label">ملاحظات</label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="3">{{ old('notes') }}</textarea>
                            @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Order Items -->
                        <div class="card mb-4">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h6 class="mb-0">عناصر الطلب</h6>
                                <button type="button" class="btn btn-sm btn-primary" onclick="addOrderItem()">
                                    <i class="fas fa-plus me-1"></i>
                                    إضافة عنصر
                                </button>
                            </div>
                            <div class="card-body">
                                <div id="orderItems">
                                    <!-- Order items will be added here -->
                                </div>
                                <div class="row mt-3">
                                    <div class="col-md-8"></div>
                                    <div class="col-md-4">
                                        <div class="card bg-light">
                                            <div class="card-body">
                                                <div class="d-flex justify-content-between">
                                                    <strong>الإجمالي:</strong>
                                                    <strong id="totalAmount">0.00 ج.م</strong>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('orders.index') }}" class="btn btn-secondary">
                                <i class="fas fa-times me-2"></i>
                                إلغاء
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>
                                حفظ الطلب
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Order Item Template -->
    <template id="orderItemTemplate">
        <div class="order-item border rounded p-3 mb-3">
            <div class="row">
                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label">اسم المنتج <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="items[INDEX][product_name]" required>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="mb-3">
                        <label class="form-label">الحجم</label>
                        <input type="text" class="form-control" name="items[INDEX][size]">
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="mb-3">
                        <label class="form-label">الكمية <span class="text-danger">*</span></label>
                        <input type="number" class="form-control quantity-input" name="items[INDEX][quantity]" min="1" required>
                    </div>
                </div>
                <div class="col-md-2">
                    <div class="mb-3">
                        <label class="form-label">سعر الوحدة <span class="text-danger">*</span></label>
                        <input type="number" class="form-control price-input" name="items[INDEX][unit_price]" min="0" step="0.01" required>
                    </div>
                </div>
                <div class="col-md-1">
                    <div class="mb-3">
                        <label class="form-label">المجموع</label>
                        <input type="text" class="form-control item-total" readonly>
                    </div>
                </div>
                <div class="col-md-1">
                    <div class="mb-3">
                        <label class="form-label">&nbsp;</label>
                        <button type="button" class="btn btn-danger btn-sm d-block" onclick="removeOrderItem(this)">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <label class="form-label">ملاحظات</label>
                    <textarea class="form-control" name="items[INDEX][notes]" rows="2"></textarea>
                </div>
            </div>
        </div>
    </template>
@endsection

@push('scripts')
    <script>
        let itemIndex = 0;

        document.addEventListener('DOMContentLoaded', function() {
            // Add first item by default
            addOrderItem();

            // Form validation
            document.getElementById('orderForm').addEventListener('submit', function(e) {
                const items = document.querySelectorAll('.order-item');
                if (items.length === 0) {
                    e.preventDefault();
                    alert('يجب إضافة عنصر واحد على الأقل للطلب');
                    return false;
                }
            });
        });

        function addOrderItem() {
            const template = document.getElementById('orderItemTemplate');
            const clone = template.content.cloneNode(true);

            // Replace INDEX with actual index
            const html = clone.querySelector('.order-item').outerHTML.replace(/INDEX/g, itemIndex);

            const container = document.getElementById('orderItems');
            container.insertAdjacentHTML('beforeend', html);

            // Add event listeners to new inputs
            const newItem = container.lastElementChild;
            const quantityInput = newItem.querySelector('.quantity-input');
            const priceInput = newItem.querySelector('.price-input');

            quantityInput.addEventListener('input', calculateItemTotal);
            priceInput.addEventListener('input', calculateItemTotal);

            itemIndex++;
            calculateTotal();
        }

        function removeOrderItem(button) {
            const item = button.closest('.order-item');
            item.remove();
            calculateTotal();
        }

        function calculateItemTotal(event) {
            const item = event.target.closest('.order-item');
            const quantity = parseFloat(item.querySelector('.quantity-input').value) || 0;
            const price = parseFloat(item.querySelector('.price-input').value) || 0;
            const total = quantity * price;

            item.querySelector('.item-total').value = total.toFixed(2) + ' ج.م';
            calculateTotal();
        }

        function calculateTotal() {
            let total = 0;
            document.querySelectorAll('.order-item').forEach(item => {
                const quantity = parseFloat(item.querySelector('.quantity-input').value) || 0;
                const price = parseFloat(item.querySelector('.price-input').value) || 0;
                total += quantity * price;
            });

            document.getElementById('totalAmount').textContent = total.toFixed(2) + ' ج.م';
        }
    </script>
@endpush

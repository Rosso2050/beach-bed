@extends('layouts.app')

@section('title', 'تعديل الطلب - نظام إدارة الشركة')

@section('page-header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="h3 mb-0">تعديل الطلب {{ $order->order_number }}</h1>
            <p class="text-muted mb-0">تعديل بيانات الطلب</p>
        </div>
        <div>
            <a href="{{ route('orders.show', $order) }}" class="btn btn-info me-2">
                <i class="fas fa-eye me-2"></i>
                عرض الطلب
            </a>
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
                    <h6 class="m-0 font-weight-bold text-primary">تعديل بيانات الطلب</h6>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('orders.update', $order) }}" id="orderForm">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <!-- Order Number (Read Only) -->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="order_number" class="form-label">رقم الطلب</label>
                                    <input type="text" class="form-control" id="order_number" value="{{ $order->order_number }}" readonly>
                                </div>
                            </div>

                            <!-- Status -->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="status" class="form-label">حالة الطلب</label>
                                    <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                                        <option value="in_production" {{ old('status', $order->status) == 'in_production' ? 'selected' : '' }}>تحت الإنتاج</option>
                                        <option value="ready_for_delivery" {{ old('status', $order->status) == 'ready_for_delivery' ? 'selected' : '' }}>جاهز للتسليم</option>
                                        <option value="delivered" {{ old('status', $order->status) == 'delivered' ? 'selected' : '' }}>تم التسليم</option>
                                        <option value="cancelled" {{ old('status', $order->status) == 'cancelled' ? 'selected' : '' }}>ملغي</option>
                                    </select>
                                    @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <!-- Client Selection -->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="client_id" class="form-label">العميل <span class="text-danger">*</span></label>
                                    <select class="form-select @error('client_id') is-invalid @enderror" id="client_id" name="client_id" required>
                                        @foreach($clients as $client)
                                            <option value="{{ $client->id }}" {{ old('client_id', $order->client_id) == $client->id ? 'selected' : '' }}>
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
                                        @foreach($sales_reps as $rep)
                                            <option value="{{ $rep->id }}" {{ old('sales_rep_id', $order->sales_rep_id) == $rep->id ? 'selected' : '' }}>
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
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="delivery_date" class="form-label">تاريخ التسليم المتوقع</label>
                                    <input type="date" class="form-control @error('delivery_date') is-invalid @enderror"
                                           id="delivery_date" name="delivery_date"
                                           value="{{ old('delivery_date', $order->delivery_date?->format('Y-m-d')) }}">
                                    @error('delivery_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- Total Amount (Read Only) -->
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="total_amount" class="form-label">القيمة الإجمالية</label>
                                    <input type="text" class="form-control" id="total_amount"
                                           value="{{ number_format($order->total_amount, 2) }} ج.م" readonly>
                                </div>
                            </div>

                            <!-- Paid Amount -->
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="paid_amount" class="form-label">المبلغ المدفوع (ج.م)</label>
                                    <input type="number" class="form-control @error('paid_amount') is-invalid @enderror"
                                           id="paid_amount" name="paid_amount"
                                           value="{{ old('paid_amount', $order->paid_amount) }}"
                                           min="0" max="{{ $order->total_amount }}" step="0.01">
                                    @error('paid_amount')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Notes -->
                        <div class="mb-4">
                            <label for="notes" class="form-label">ملاحظات</label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" id="notes" name="notes" rows="3">{{ old('notes', $order->notes) }}</textarea>
                            @error('notes')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- Order Items (Read Only) -->
                        <div class="card mb-4">
                            <div class="card-header">
                                <h6 class="mb-0">عناصر الطلب</h6>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead>
                                        <tr>
                                            <th>المنتج</th>
                                            <th>الحجم</th>
                                            <th>الكمية</th>
                                            <th>سعر الوحدة</th>
                                            <th>المجموع</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($order->orderItems as $item)
                                            <tr>
                                                <td>{{ $item->product_name }}</td>
                                                <td>{{ $item->size ?? '-' }}</td>
                                                <td>{{ $item->quantity }}</td>
                                                <td>{{ number_format($item->unit_price, 2) }} ج.م</td>
                                                <td><strong>{{ number_format($item->total_price, 2) }} ج.م</strong></td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                        <tfoot>
                                        <tr class="table-primary">
                                            <th colspan="4">الإجمالي</th>
                                            <th>{{ number_format($order->total_amount, 2) }} ج.م</th>
                                        </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- Payment Summary -->
                        <div class="row mb-4">
                            <div class="col-md-6 offset-md-6">
                                <div class="card bg-light">
                                    <div class="card-body">
                                        <h6 class="card-title">ملخص المدفوعات</h6>
                                        <div class="d-flex justify-content-between mb-2">
                                            <span>القيمة الإجمالية:</span>
                                            <strong>{{ number_format($order->total_amount, 2) }} ج.م</strong>
                                        </div>
                                        <div class="d-flex justify-content-between mb-2">
                                            <span>المدفوع:</span>
                                            <span class="text-success">{{ number_format($order->paid_amount, 2) }} ج.م</span>
                                        </div>
                                        <hr>
                                        <div class="d-flex justify-content-between">
                                            <span>المتبقي:</span>
                                            <strong class="text-danger">{{ number_format($order->outstanding_amount, 2) }} ج.م</strong>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('orders.show', $order) }}" class="btn btn-secondary">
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
            const paidAmountInput = document.getElementById('paid_amount');
            const totalAmount = {{ $order->total_amount }};

            paidAmountInput.addEventListener('input', function() {
                const paidAmount = parseFloat(this.value) || 0;
                if (paidAmount > totalAmount) {
                    this.value = totalAmount;
                    alert('المبلغ المدفوع لا يمكن أن يتجاوز القيمة الإجمالية للطلب');
                }
            });
        });
    </script>
@endpush

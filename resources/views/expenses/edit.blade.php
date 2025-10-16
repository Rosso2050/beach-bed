@extends('layouts.app')

@section('title', 'تعديل المصروف')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h2 class="page-title">تعديل المصروف</h2>
                    <div class="d-flex gap-2">
                        <a href="{{ route('expenses.show', $expense) }}" class="btn btn-info">
                            <i class="fas fa-eye me-1"></i>
                            عرض
                        </a>
                        <a href="{{ route('expenses.index') }}" class="btn btn-secondary">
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
                    <form action="{{ route('expenses.update', $expense) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="category" class="form-label">الفئة <span class="text-danger">*</span></label>
                                    <select class="form-select @error('category') is-invalid @enderror" id="category" name="category" required>
                                        <option value="">اختر الفئة</option>
                                        @foreach(\App\Models\Expense::CATEGORIES as $key => $value)
                                            <option value="{{ $key }}" {{ (old('category', $expense->category) == $key) ? 'selected' : '' }}>{{ $value }}</option>
                                        @endforeach
                                    </select>
                                    @error('category')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="amount" class="form-label">المبلغ <span class="text-danger">*</span></label>
                                    <input type="number" step="0.01" class="form-control @error('amount') is-invalid @enderror" 
                                           id="amount" name="amount" value="{{ old('amount', $expense->amount) }}" required>
                                    @error('amount')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="order_id" class="form-label">الطلب المرتبط</label>
                                    <select class="form-select @error('order_id') is-invalid @enderror" id="order_id" name="order_id">
                                        <option value="">اختر الطلب (اختياري)</option>
                                        @if($expense->order)
                                            <option value="{{ $expense->order->id }}" selected>{{ $expense->order->order_number }} - {{ $expense->order->client->name }}</option>
                                        @endif
                                    </select>
                                    @error('order_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="worker_id" class="form-label">العامل المرتبط</label>
                                    <select class="form-select @error('worker_id') is-invalid @enderror" id="worker_id" name="worker_id">
                                        <option value="">اختر العامل (اختياري)</option>
                                        @if($expense->worker)
                                            <option value="{{ $expense->worker->id }}" selected>{{ $expense->worker->name }}</option>
                                        @endif
                                    </select>
                                    @error('worker_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <div class="mb-3">
                                    <label for="description" class="form-label">الوصف <span class="text-danger">*</span></label>
                                    <textarea class="form-control @error('description') is-invalid @enderror" 
                                              id="description" name="description" rows="3" required>{{ old('description', $expense->description) }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="expense_date" class="form-label">تاريخ المصروف <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control @error('expense_date') is-invalid @enderror" 
                                           id="expense_date" name="expense_date" value="{{ old('expense_date', $expense->expense_date->format('Y-m-d')) }}" required>
                                    @error('expense_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('expenses.show', $expense) }}" class="btn btn-secondary">إلغاء</a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-1"></i>
                                حفظ التعديلات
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
    // Load orders and workers dynamically
    document.addEventListener('DOMContentLoaded', function() {
        const currentOrderId = {{ $expense->order_id ?? 'null' }};
        const currentWorkerId = {{ $expense->worker_id ?? 'null' }};

        // Load orders
        fetch('/lookups/orders')
            .then(response => response.json())
            .then(data => {
                const orderSelect = document.getElementById('order_id');
                data.forEach(order => {
                    if (order.id !== currentOrderId) {
                        const option = document.createElement('option');
                        option.value = order.id;
                        option.textContent = `${order.order_number} - ${order.client.name}`;
                        orderSelect.appendChild(option);
                    }
                });
            })
            .catch(error => console.error('Error loading orders:', error));

        // Load workers
        fetch('/lookups/workers')
            .then(response => response.json())
            .then(data => {
                const workerSelect = document.getElementById('worker_id');
                data.forEach(worker => {
                    if (worker.id !== currentWorkerId) {
                        const option = document.createElement('option');
                        option.value = worker.id;
                        option.textContent = worker.name;
                        workerSelect.appendChild(option);
                    }
                });
            })
            .catch(error => console.error('Error loading workers:', error));
    });
</script>
@endpush
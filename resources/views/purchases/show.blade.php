@extends('layouts.app')

@section('title', 'تفاصيل المشترى')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="page-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h2 class="page-title">تفاصيل المشترى #{{ $purchase->id }}</h2>
                    <div class="d-flex gap-2">
                        <a href="{{ route('purchases.edit', $purchase) }}" class="btn btn-warning">
                            <i class="fas fa-edit me-1"></i>
                            تعديل
                        </a>
                        <form action="{{ route('purchases.destroy', $purchase) }}" method="POST" class="d-inline" 
                              onsubmit="return confirm('هل أنت متأكد من حذف هذا المشترى؟')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-trash me-1"></i>
                                حذف
                            </button>
                        </form>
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
        <!-- Purchase Details -->
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">معلومات المشترى</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">اسم المورد:</label>
                                <p class="mb-0">{{ $purchase->supplier_name }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">نوع المادة:</label>
                                <p class="mb-0">
                                    <span class="badge bg-info">{{ \App\Models\Purchase::MATERIAL_TYPES[$purchase->material_type] ?? $purchase->material_type }}</span>
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label fw-bold">الكمية:</label>
                                <p class="mb-0">{{ number_format($purchase->quantity, 2) }}</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label fw-bold">سعر الوحدة:</label>
                                <p class="mb-0">{{ number_format($purchase->unit_price, 2) }} ج.م</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label class="form-label fw-bold">التكلفة الإجمالية:</label>
                                <p class="mb-0 text-success fw-bold">{{ number_format($purchase->total_cost, 2) }} ج.م</p>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">تاريخ الشراء:</label>
                                <p class="mb-0">{{ $purchase->purchase_date?->format('Y-m-d') ?? 'غير محدد' }}</p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">تاريخ التسليم المتوقع:</label>
                                <p class="mb-0">{{ $purchase->delivery_date?->format('Y-m-d') ?? 'غير محدد' }}</p>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">الحالة:</label>
                                <p class="mb-0">
                                    @php
                                        $statusColors = [
                                            'pending' => 'warning',
                                            'ordered' => 'info',
                                            'delivered' => 'success',
                                            'cancelled' => 'danger'
                                        ];
                                        $color = $statusColors[$purchase->status] ?? 'secondary';
                                    @endphp
                                    <span class="badge bg-{{ $color }}">{{ \App\Models\Purchase::STATUSES[$purchase->status] ?? $purchase->status }}</span>
                                </p>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label class="form-label fw-bold">الطلب المرتبط:</label>
                                <p class="mb-0">
                                    @if($purchase->order)
                                        <a href="{{ route('orders.show', $purchase->order) }}" class="text-decoration-none">
                                            {{ $purchase->order->order_number }} - {{ $purchase->order->client->name }}
                                        </a>
                                    @else
                                        غير مرتبط بطلب
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>

                    @if($purchase->notes)
                    <div class="row">
                        <div class="col-12">
                            <div class="mb-3">
                                <label class="form-label fw-bold">ملاحظات:</label>
                                <p class="mb-0">{{ $purchase->notes }}</p>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Statistics and Quick Actions -->
        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">إحصائيات سريعة</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <div class="p-3 bg-light rounded">
                            <div class="d-flex justify-content-between">
                                <span>التكلفة الإجمالية:</span>
                                <strong class="text-success">{{ number_format($purchase->total_cost, 2) }} ج.م</strong>
                            </div>
                        </div>
                        
                        <div class="p-3 bg-light rounded">
                            <div class="d-flex justify-content-between">
                                <span>الكمية:</span>
                                <strong>{{ number_format($purchase->quantity, 2) }}</strong>
                            </div>
                        </div>

                        <div class="p-3 bg-light rounded">
                            <div class="d-flex justify-content-between">
                                <span>سعر الوحدة:</span>
                                <strong>{{ number_format($purchase->unit_price, 2) }} ج.م</strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="card-title mb-0">إجراءات سريعة</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('purchases.edit', $purchase) }}" class="btn btn-outline-warning">
                            <i class="fas fa-edit me-1"></i>
                            تعديل المشترى
                        </a>
                        
                        @if($purchase->order)
                        <a href="{{ route('orders.show', $purchase->order) }}" class="btn btn-outline-info">
                            <i class="fas fa-eye me-1"></i>
                            عرض الطلب المرتبط
                        </a>
                        @endif

                        <a href="{{ route('purchases.create') }}" class="btn btn-outline-success">
                            <i class="fas fa-plus me-1"></i>
                            إضافة مشترى جديد
                        </a>
                    </div>
                </div>
            </div>

            <!-- Timeline -->
            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="card-title mb-0">التواريخ المهمة</h5>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        @if($purchase->purchase_date)
                        <div class="timeline-item">
                            <div class="timeline-marker bg-success"></div>
                            <div class="timeline-content">
                                <h6 class="timeline-title">تاريخ الشراء</h6>
                                <p class="timeline-text">{{ $purchase->purchase_date->format('Y-m-d') }}</p>
                            </div>
                        </div>
                        @endif

                        @if($purchase->delivery_date)
                        <div class="timeline-item">
                            <div class="timeline-marker bg-info"></div>
                            <div class="timeline-content">
                                <h6 class="timeline-title">تاريخ التسليم المتوقع</h6>
                                <p class="timeline-text">{{ $purchase->delivery_date->format('Y-m-d') }}</p>
                            </div>
                        </div>
                        @endif

                        <div class="timeline-item">
                            <div class="timeline-marker bg-secondary"></div>
                            <div class="timeline-content">
                                <h6 class="timeline-title">تاريخ الإنشاء</h6>
                                <p class="timeline-text">{{ $purchase->created_at->format('Y-m-d H:i') }}</p>
                            </div>
                        </div>

                        @if($purchase->updated_at != $purchase->created_at)
                        <div class="timeline-item">
                            <div class="timeline-marker bg-warning"></div>
                            <div class="timeline-content">
                                <h6 class="timeline-title">آخر تحديث</h6>
                                <p class="timeline-text">{{ $purchase->updated_at->format('Y-m-d H:i') }}</p>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.timeline {
    position: relative;
    padding-left: 30px;
}

.timeline-item {
    position: relative;
    margin-bottom: 20px;
}

.timeline-marker {
    position: absolute;
    left: -35px;
    top: 5px;
    width: 12px;
    height: 12px;
    border-radius: 50%;
}

.timeline-item:not(:last-child)::before {
    content: '';
    position: absolute;
    left: -30px;
    top: 17px;
    width: 2px;
    height: calc(100% + 8px);
    background-color: #dee2e6;
}

.timeline-title {
    font-size: 0.9rem;
    margin-bottom: 5px;
    color: #495057;
}

.timeline-text {
    font-size: 0.8rem;
    color: #6c757d;
    margin-bottom: 0;
}
</style>
@endpush
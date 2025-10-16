@extends('layouts.app')

@section('title', 'عرض الطلب - نظام إدارة الشركة')

@section('page-header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="h3 mb-0">الطلب {{ $order->order_number }}</h1>
            <p class="text-muted mb-0">تفاصيل الطلب الكاملة</p>
        </div>
        <div>
            <a href="{{ route('orders.edit', $order) }}" class="btn btn-primary me-2">
                <i class="fas fa-edit me-2"></i>
                تعديل
            </a>
            <button class="btn btn-success me-2" data-print>
                <i class="fas fa-print me-2"></i>
                طباعة
            </button>
            <a href="{{ route('orders.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-right me-2"></i>
                العودة للقائمة
            </a>
        </div>
    </div>
@endsection

@section('content')
    <div class="row">
        <!-- Order Details -->
        <div class="col-lg-8">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">تفاصيل الطلب</h6>
                </div>
                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6 class="text-muted">رقم الطلب</h6>
                            <p class="h5">{{ $order->order_number }}</p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted">حالة الطلب</h6>
                            <span class="badge bg-{{
                            $order->status == 'delivered' ? 'success' :
                            ($order->status == 'ready_for_delivery' ? 'info' :
                            ($order->status == 'in_production' ? 'warning' : 'danger'))
                        }} fs-6">
                            {{ $order->status_name }}
                        </span>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6 class="text-muted">العميل</h6>
                            <div class="d-flex align-items-center">
                                <div class="avatar-sm bg-{{ $order->client->client_type == 'company' ? 'info' : 'secondary' }} rounded-circle d-flex align-items-center justify-content-center me-3">
                                    <i class="fas fa-{{ $order->client->client_type == 'company' ? 'building' : 'user' }} text-white"></i>
                                </div>
                                <div>
                                    <p class="h6 mb-0">{{ $order->client->name }}</p>
                                    <small class="text-muted">{{ $order->client->phone }}</small>
                                    @if($order->client->email)
                                        <br><small class="text-muted">{{ $order->client->email }}</small>
                                    @endif
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted">مندوب المبيعات</h6>
                            <p>{{ $order->salesRep->name }}</p>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <h6 class="text-muted">تاريخ الإنشاء</h6>
                            <p>{{ $order->created_at->format('Y/m/d H:i') }}</p>
                        </div>
                        <div class="col-md-6">
                            <h6 class="text-muted">تاريخ التسليم المتوقع</h6>
                            <p>{{ $order->delivery_date ? $order->delivery_date->format('Y/m/d') : 'غير محدد' }}</p>
                        </div>
                    </div>

                    @if($order->notes)
                        <div class="mb-4">
                            <h6 class="text-muted">ملاحظات</h6>
                            <p class="bg-light p-3 rounded">{{ $order->notes }}</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Order Items -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">عناصر الطلب</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead class="table-light">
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
                                    <td>
                                        <strong>{{ $item->product_name }}</strong>
                                        @if($item->notes)
                                            <br><small class="text-muted">{{ $item->notes }}</small>
                                        @endif
                                    </td>
                                    <td>{{ $item->size ?? '-' }}</td>
                                    <td class="text-center">{{ $item->quantity }}</td>
                                    <td class="text-end">{{ number_format($item->unit_price, 2) }} ج.م</td>
                                    <td class="text-end"><strong>{{ number_format($item->total_price, 2) }} ج.م</strong></td>
                                </tr>
                            @endforeach
                            </tbody>
                            <tfoot class="table-primary">
                            <tr>
                                <th colspan="4" class="text-end">الإجمالي</th>
                                <th class="text-end">{{ number_format($order->total_amount, 2) }} ج.م</th>
                            </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Related Expenses -->
            @if($order->expenses->count() > 0)
                <div class="card shadow mb-4">
                    <div class="card-header py-3">
                        <h6 class="m-0 font-weight-bold text-primary">المصروفات المرتبطة</h6>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                <tr>
                                    <th>الوصف</th>
                                    <th>الفئة</th>
                                    <th>المبلغ</th>
                                    <th>التاريخ</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($order->expenses as $expense)
                                    <tr>
                                        <td>{{ $expense->description }}</td>
                                        <td>{{ $expense->category_name }}</td>
                                        <td>{{ number_format($expense->amount, 2) }} ج.م</td>
                                        <td>{{ $expense->expense_date->format('Y/m/d') }}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                                <tfoot>
                                <tr class="table-light">
                                    <th colspan="2">إجمالي المصروفات</th>
                                    <th>{{ number_format($order->expenses->sum('amount'), 2) }} ج.م</th>
                                    <th></th>
                                </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <!-- Sidebar -->
        <div class="col-lg-4">
            <!-- Payment Summary -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-success">ملخص المدفوعات</h6>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-3">
                        <span>القيمة الإجمالية:</span>
                        <strong class="h5">{{ number_format($order->total_amount, 2) }} ج.م</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span>المدفوع:</span>
                        <span class="text-success h6">{{ number_format($order->paid_amount, 2) }} ج.م</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-3">
                        <span>المتبقي:</span>
                        <strong class="text-danger h5">{{ number_format($order->outstanding_amount, 2) }} ج.م</strong>
                    </div>

                    <!-- Payment Progress -->
                    <div class="mb-3">
                        <small class="text-muted">نسبة السداد</small>
                        <div class="progress mt-1">
                            <div class="progress-bar bg-success" role="progressbar"
                                 style="width: {{ $order->total_amount > 0 ? ($order->paid_amount / $order->total_amount) * 100 : 0 }}%">
                                {{ $order->total_amount > 0 ? round(($order->paid_amount / $order->total_amount) * 100, 1) : 0 }}%
                            </div>
                        </div>
                    </div>

                    @if($order->outstanding_amount > 0)
                        <a href="{{ route('payments.create', ['order_id' => $order->id]) }}" class="btn btn-success btn-sm w-100 mb-2">
                            <i class="fas fa-plus me-2"></i>
                            إضافة دفعة
                        </a>
                    @endif
                    
                    <a href="{{ route('orders.payments', $order) }}" class="btn btn-info btn-sm w-100">
                        <i class="fas fa-money-bill-wave me-2"></i>
                        عرض جميع الدفعات
                    </a>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">إجراءات سريعة</h6>
                </div>
                <div class="card-body">
                    @if($order->status == 'in_production')
                        <button class="btn btn-info btn-sm w-100 mb-2" onclick="updateStatus('ready_for_delivery')">
                            <i class="fas fa-truck me-2"></i>
                            جاهز للتسليم
                        </button>
                    @endif

                    @if($order->status == 'ready_for_delivery')
                        <button class="btn btn-success btn-sm w-100 mb-2" onclick="updateStatus('delivered')">
                            <i class="fas fa-check-circle me-2"></i>
                            تم التسليم
                        </button>
                    @endif

                    <a href="{{ route('expenses.create', ['order_id' => $order->id]) }}" class="btn btn-warning btn-sm w-100 mb-2">
                        <i class="fas fa-money-bill me-2"></i>
                        إضافة مصروف
                    </a>

                    <a href="{{ route('orders.duplicate', $order) }}" class="btn btn-secondary btn-sm w-100">
                        <i class="fas fa-copy me-2"></i>
                        نسخ الطلب
                    </a>
                </div>
            </div>

            <!-- Order Timeline -->
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">تاريخ الطلب</h6>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        <div class="timeline-item">
                            <div class="timeline-marker bg-primary"></div>
                            <div class="timeline-content">
                                <h6 class="mb-1">تم إنشاء الطلب</h6>
                                <small class="text-muted">{{ $order->created_at->format('Y/m/d H:i') }}</small>
                            </div>
                        </div>

                        @if($order->status != 'in_production')
                            <div class="timeline-item">
                                <div class="timeline-marker bg-info"></div>
                                <div class="timeline-content">
                                    <h6 class="mb-1">جاهز للتسليم</h6>
                                    <small class="text-muted">{{ $order->updated_at->format('Y/m/d H:i') }}</small>
                                </div>
                            </div>
                        @endif

                        @if($order->status == 'delivered')
                            <div class="timeline-item">
                                <div class="timeline-marker bg-success"></div>
                                <div class="timeline-content">
                                    <h6 class="mb-1">تم التسليم</h6>
                                    <small class="text-muted">{{ $order->updated_at->format('Y/m/d H:i') }}</small>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Payment Modal -->
    <div class="modal fade" id="paymentModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">إضافة دفعة جديدة</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="{{ route('orders.add-payment', $order) }}">
                    @csrf
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="amount" class="form-label">المبلغ (ج.م)</label>
                            <input type="number" class="form-control" id="amount" name="amount"
                                   min="0" max="{{ $order->outstanding_amount }}" step="0.01" required>
                            <small class="text-muted">الحد الأقصى: {{ number_format($order->outstanding_amount, 2) }} ج.م</small>
                        </div>
                        <div class="mb-3">
                            <label for="payment_notes" class="form-label">ملاحظات</label>
                            <textarea class="form-control" id="payment_notes" name="notes" rows="3"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                        <button type="submit" class="btn btn-success">إضافة الدفعة</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .timeline {
            position: relative;
            padding-right: 1.5rem;
        }

        .timeline::before {
            content: '';
            position: absolute;
            top: 0;
            right: 0.5rem;
            height: 100%;
            width: 2px;
            background: #e3e6f0;
        }

        .timeline-item {
            position: relative;
            margin-bottom: 1.5rem;
        }

        .timeline-marker {
            position: absolute;
            top: 0;
            right: -0.5rem;
            width: 1rem;
            height: 1rem;
            border-radius: 50%;
            border: 2px solid white;
            z-index: 1;
        }

        .timeline-content {
            padding-right: 1.5rem;
        }

        @media print {
            .btn, .modal, .timeline {
                display: none !important;
            }
        }
    </style>
@endpush

@push('scripts')
    <script>
        function updateStatus(status) {
            if (confirm('هل أنت متأكد من تغيير حالة الطلب؟')) {
                fetch(`/api/orders/{{ $order->id }}/status`, {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({ status: status })
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            showNotification('تم تحديث حالة الطلب بنجاح', 'success');
                            location.reload();
                        } else {
                            showNotification('حدث خطأ أثناء تحديث الحالة', 'error');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        showNotification('حدث خطأ أثناء تحديث الحالة', 'error');
                    });
            }
        }
    </script>
@endpush

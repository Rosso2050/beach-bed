@extends('layouts.app')

@section('title', 'دفعات الطلب - نظام إدارة الشركة')

@section('page-header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="h3 mb-0">دفعات الطلب {{ $order->order_number }}</h1>
            <p class="text-muted mb-0">العميل: {{ $order->client->name }}</p>
        </div>
        <div>
            <a href="{{ route('payments.create', ['order_id' => $order->id]) }}" class="btn btn-primary me-2">
                <i class="fas fa-plus me-2"></i>
                إضافة دفعة
            </a>
            <a href="{{ route('orders.show', $order) }}" class="btn btn-secondary">
                <i class="fas fa-arrow-right me-2"></i>
                العودة للطلب
            </a>
        </div>
    </div>
@endsection

@section('content')
    <!-- Order Summary -->
    <div class="row mb-4">
        <div class="col-lg-12">
            <div class="card shadow">
                <div class="card-body">
                    <div class="row text-center">
                        <div class="col-md-3">
                            <h6 class="text-muted">إجمالي الطلب</h6>
                            <h4 class="text-primary">{{ number_format($order->total_amount, 2) }} ج.م</h4>
                        </div>
                        <div class="col-md-3">
                            <h6 class="text-muted">المدفوع</h6>
                            <h4 class="text-success">{{ number_format($order->paid_amount, 2) }} ج.م</h4>
                        </div>
                        <div class="col-md-3">
                            <h6 class="text-muted">المتبقي</h6>
                            <h4 class="text-danger">{{ number_format($order->outstanding_amount, 2) }} ج.م</h4>
                        </div>
                        <div class="col-md-3">
                            <h6 class="text-muted">نسبة السداد</h6>
                            <h4 class="text-info">{{ $order->total_amount > 0 ? number_format(($order->paid_amount / $order->total_amount) * 100, 1) : 0 }}%</h4>
                        </div>
                    </div>
                    
                    <!-- Progress Bar -->
                    <div class="mt-3">
                        <div class="progress" style="height: 10px;">
                            <div class="progress-bar bg-success" role="progressbar" 
                                 style="width: {{ $order->total_amount > 0 ? ($order->paid_amount / $order->total_amount) * 100 : 0 }}%">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Payments List -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">سجل الدفعات</h6>
                </div>
                <div class="card-body">
                    @if($payments->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>المبلغ</th>
                                        <th>نوع الدفعة</th>
                                        <th>طريقة الدفع</th>
                                        <th>تاريخ الدفع</th>
                                        <th>استلمها</th>
                                        <th>ملاحظات</th>
                                        <th>الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($payments as $payment)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>
                                                <span class="fw-bold text-success">
                                                    {{ number_format($payment->amount, 2) }} ج.م
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge bg-{{
                                                    $payment->payment_type == 'deposit' ? 'info' :
                                                    ($payment->payment_type == 'full' ? 'success' : 'warning')
                                                }}">
                                                    {{ $payment->payment_type_name }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge bg-secondary">
                                                    {{ $payment->payment_method_name }}
                                                </span>
                                            </td>
                                            <td>{{ $payment->payment_date->format('Y-m-d') }}</td>
                                            <td>{{ $payment->receivedBy->name ?? 'غير محدد' }}</td>
                                            <td>
                                                @if($payment->notes)
                                                    <span class="text-muted" title="{{ $payment->notes }}">
                                                        {{ Str::limit($payment->notes, 30) }}
                                                    </span>
                                                @else
                                                    <span class="text-muted">-</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('payments.show', $payment) }}" 
                                                       class="btn btn-sm btn-info" title="عرض">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('payments.edit', $payment) }}" 
                                                       class="btn btn-sm btn-warning" title="تعديل">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <form action="{{ route('payments.destroy', $payment) }}" 
                                                          method="POST" class="d-inline" 
                                                          onsubmit="return confirm('هل أنت متأكد من حذف هذه الدفعة؟')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger" title="حذف">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr class="table-info">
                                        <th colspan="1">الإجمالي</th>
                                        <th>{{ number_format($payments->sum('amount'), 2) }} ج.م</th>
                                        <th colspan="6"></th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-money-bill-wave fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">لا توجد دفعات لهذا الطلب</h5>
                            <p class="text-muted">ابدأ بإضافة أول دفعة للطلب</p>
                            <a href="{{ route('payments.create', ['order_id' => $order->id]) }}" class="btn btn-primary">
                                <i class="fas fa-plus me-2"></i>
                                إضافة دفعة
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    $('#dataTable').DataTable({
        "language": {
            "url": "//cdn.datatables.net/plug-ins/1.10.25/i18n/Arabic.json"
        },
        "order": [[ 4, "desc" ]], // Sort by payment date descending
        "pageLength": 25
    });
});
</script>
@endsection
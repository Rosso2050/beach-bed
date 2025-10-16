@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>طلبات العميل: {{ $client->name }}</h4>
                    <div>
                        <a href="{{ route('clients.show', $client) }}" class="btn btn-secondary">العودة لتفاصيل العميل</a>
                        <a href="{{ route('orders.create', ['client_id' => $client->id]) }}" class="btn btn-primary">إضافة طلب جديد</a>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <div class="card bg-light">
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-3">
                                            <strong>اسم العميل:</strong> {{ $client->name }}
                                        </div>
                                        <div class="col-md-3">
                                            <strong>الهاتف:</strong> {{ $client->phone }}
                                        </div>
                                        <div class="col-md-3">
                                            <strong>البريد الإلكتروني:</strong> {{ $client->email ?? 'غير محدد' }}
                                        </div>
                                        <div class="col-md-3">
                                            <strong>العنوان:</strong> {{ $client->address ?? 'غير محدد' }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row mb-4">
                        @php
                            $totalOrders = $orders->count();
                            $totalAmount = $orders->sum('total_amount');
                            $pendingOrders = $orders->where('status', 'pending')->count();
                            $completedOrders = $orders->where('status', 'completed')->count();
                        @endphp
                        <div class="col-md-3">
                            <div class="card bg-primary text-white">
                                <div class="card-body">
                                    <h5>إجمالي الطلبات</h5>
                                    <h3>{{ $totalOrders }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-success text-white">
                                <div class="card-body">
                                    <h5>إجمالي المبلغ</h5>
                                    <h3>{{ number_format($totalAmount, 2) }} ج.م</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-warning text-white">
                                <div class="card-body">
                                    <h5>طلبات معلقة</h5>
                                    <h3>{{ $pendingOrders }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card bg-info text-white">
                                <div class="card-body">
                                    <h5>طلبات مكتملة</h5>
                                    <h3>{{ $completedOrders }}</h3>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>رقم الطلب</th>
                                    <th>تاريخ الطلب</th>
                                    <th>الوصف</th>
                                    <th>المبلغ الإجمالي</th>
                                    <th>الحالة</th>
                                    <th>تاريخ التسليم</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($orders as $order)
                                    <tr>
                                        <td>
                                            <strong>#{{ $order->id }}</strong>
                                        </td>
                                        <td>{{ $order->order_date->format('Y-m-d') }}</td>
                                        <td>{{ Str::limit($order->description, 50) }}</td>
                                        <td>{{ number_format($order->total_amount, 2) }} ج.م</td>
                                        <td>
                                            @switch($order->status)
                                                @case('pending')
                                                    <span class="badge badge-warning">معلق</span>
                                                    @break
                                                @case('in_progress')
                                                    <span class="badge badge-info">قيد التنفيذ</span>
                                                    @break
                                                @case('completed')
                                                    <span class="badge badge-success">مكتمل</span>
                                                    @break
                                                @case('cancelled')
                                                    <span class="badge badge-danger">ملغي</span>
                                                    @break
                                                @default
                                                    <span class="badge badge-secondary">{{ $order->status }}</span>
                                            @endswitch
                                        </td>
                                        <td>{{ $order->delivery_date ? $order->delivery_date->format('Y-m-d') : 'غير محدد' }}</td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-info">عرض</a>
                                                <a href="{{ route('orders.edit', $order) }}" class="btn btn-sm btn-warning">تعديل</a>
                                                @if($order->status !== 'completed')
                                                    <form method="POST" action="{{ route('orders.destroy', $order) }}" style="display: inline;">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('هل أنت متأكد من حذف هذا الطلب؟')">حذف</button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">لا توجد طلبات لهذا العميل</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($orders->hasPages())
                        <div class="d-flex justify-content-center">
                            {{ $orders->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
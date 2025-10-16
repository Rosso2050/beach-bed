@extends('layouts.app')

@section('title', 'عرض العميل - نظام إدارة الشركة')

@section('page-header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="h3 mb-0">{{ $client->name }}</h1>
            <p class="text-muted mb-0">تفاصيل العميل الكاملة</p>
        </div>
        <div>
            <a href="{{ route('orders.create', ['client_id' => $client->id]) }}" class="btn btn-success me-2">
                <i class="fas fa-plus me-2"></i>
                طلب جديد
            </a>
            <a href="{{ route('clients.edit', $client) }}" class="btn btn-primary me-2">
                <i class="fas fa-edit me-2"></i>
                تعديل
            </a>
            <a href="{{ route('clients.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-right me-2"></i>
                العودة للقائمة
            </a>
        </div>
    </div>
@endsection

@section('content')
    <div class="row">
        <!-- Client Details -->
        <div class="col-lg-4">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">بيانات العميل</h6>
                </div>
                <div class="card-body text-center">
                    <div class="avatar-lg bg-{{ $client->client_type == 'company' ? 'info' : 'secondary' }} rounded-circle d-flex align-items-center justify-content-center mx-auto mb-3">
                        <i class="fas fa-{{ $client->client_type == 'company' ? 'building' : 'user' }} fa-3x text-white"></i>
                    </div>

                    <h4 class="mb-1">{{ $client->name }}</h4>
                    <span class="badge bg-{{ $client->client_type == 'company' ? 'info' : 'secondary' }} mb-3">
                    {{ $client->client_type_name }}
                </span>

                    <div class="text-start">
                        <div class="mb-3">
                            <h6 class="text-muted mb-1">رقم الهاتف</h6>
                            <p class="mb-0">
                                <i class="fas fa-phone me-2 text-primary"></i>
                                <a href="tel:{{ $client->phone }}" class="text-decoration-none">{{ $client->phone }}</a>
                            </p>
                        </div>

                        @if($client->email)
                            <div class="mb-3">
                                <h6 class="text-muted mb-1">البريد الإلكتروني</h6>
                                <p class="mb-0">
                                    <i class="fas fa-envelope me-2 text-primary"></i>
                                    <a href="mailto:{{ $client->email }}" class="text-decoration-none">{{ $client->email }}</a>
                                </p>
                            </div>
                        @endif

                        @if($client->address)
                            <div class="mb-3">
                                <h6 class="text-muted mb-1">العنوان</h6>
                                <p class="mb-0">
                                    <i class="fas fa-map-marker-alt me-2 text-primary"></i>
                                    {{ $client->address }}
                                </p>
                            </div>
                        @endif

                        <div class="mb-3">
                            <h6 class="text-muted mb-1">الحالة</h6>
                            <span class="badge bg-{{ $client->is_active ? 'success' : 'danger' }}">
                            <i class="fas fa-{{ $client->is_active ? 'check-circle' : 'times-circle' }} me-1"></i>
                            {{ $client->is_active ? 'نشط' : 'غير نشط' }}
                        </span>
                        </div>

                        <div class="mb-3">
                            <h6 class="text-muted mb-1">تاريخ التسجيل</h6>
                            <p class="mb-0">
                                <i class="fas fa-calendar me-2 text-primary"></i>
                                {{ $client->created_at->format('Y/m/d') }}
                            </p>
                        </div>
                    </div>

                    @if($client->notes)
                        <div class="mt-4">
                            <h6 class="text-muted mb-2">ملاحظات</h6>
                            <div class="bg-light p-3 rounded text-start">
                                {{ $client->notes }}
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Financial Summary -->
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-success">الملخص المالي</h6>
                </div>
                <div class="card-body">
                    <div class="d-flex justify-content-between mb-3">
                        <span>إجمالي العقود:</span>
                        <strong class="h6">{{ number_format($client->total_contracts, 2) }} ج.م</strong>
                    </div>
                    <div class="d-flex justify-content-between mb-3">
                        <span>المدفوع:</span>
                        <span class="text-success h6">{{ number_format($client->paid_amount, 2) }} ج.م</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between">
                        <span>المتبقي:</span>
                        <strong class="text-danger h5">{{ number_format($client->outstanding_amount, 2) }} ج.م</strong>
                    </div>

                    <!-- Payment Progress -->
                    @if($client->total_contracts > 0)
                        <div class="mt-3">
                            <small class="text-muted">نسبة السداد</small>
                            <div class="progress mt-1">
                                <div class="progress-bar bg-success" role="progressbar"
                                     style="width: {{ ($client->paid_amount / $client->total_contracts) * 100 }}%">
                                    {{ round(($client->paid_amount / $client->total_contracts) * 100, 1) }}%
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- Orders History -->
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">تاريخ الطلبات ({{ $client->orders->count() }})</h6>
                    <a href="{{ route('orders.create', ['client_id' => $client->id]) }}" class="btn btn-sm btn-primary">
                        <i class="fas fa-plus me-1"></i>
                        طلب جديد
                    </a>
                </div>
                <div class="card-body">
                    @if($client->orders->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead class="table-light">
                                <tr>
                                    <th>رقم الطلب</th>
                                    <th>التاريخ</th>
                                    <th>القيمة</th>
                                    <th>المدفوع</th>
                                    <th>المتبقي</th>
                                    <th>الحالة</th>
                                    <th>الإجراءات</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($client->orders->sortByDesc('created_at') as $order)
                                    <tr>
                                        <td>
                                            <a href="{{ route('orders.show', $order) }}" class="text-decoration-none">
                                                <strong>{{ $order->order_number }}</strong>
                                            </a>
                                        </td>
                                        <td>{{ $order->created_at->format('Y/m/d') }}</td>
                                        <td>{{ number_format($order->total_amount, 2) }} ج.م</td>
                                        <td class="text-success">{{ number_format($order->paid_amount, 2) }} ج.م</td>
                                        <td class="text-danger">{{ number_format($order->outstanding_amount, 2) }} ج.م</td>
                                        <td>
                                        <span class="badge bg-{{
                                            $order->status == 'delivered' ? 'success' :
                                            ($order->status == 'ready_for_delivery' ? 'info' :
                                            ($order->status == 'in_production' ? 'warning' : 'danger'))
                                        }}">
                                            {{ $order->status_name }}
                                        </span>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-outline-info" title="عرض">
                                                    <i class="fas fa-eye"></i>
                                                </a>
                                                <a href="{{ route('orders.edit', $order) }}" class="btn btn-sm btn-outline-primary" title="تعديل">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                                <tfoot class="table-primary">
                                <tr>
                                    <th colspan="2">الإجمالي</th>
                                    <th>{{ number_format($client->orders->sum('total_amount'), 2) }} ج.م</th>
                                    <th>{{ number_format($client->orders->sum('paid_amount'), 2) }} ج.م</th>
                                    <th>{{ number_format($client->orders->sum('total_amount') - $client->orders->sum('paid_amount'), 2) }} ج.م</th>
                                    <th colspan="2"></th>
                                </tr>
                                </tfoot>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">لا توجد طلبات</h5>
                            <p class="text-muted">لم يتم إنشاء أي طلبات لهذا العميل بعد.</p>
                            <a href="{{ route('orders.create', ['client_id' => $client->id]) }}" class="btn btn-primary">
                                <i class="fas fa-plus me-2"></i>
                                إنشاء أول طلب
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .avatar-lg {
            width: 5rem;
            height: 5rem;
        }
    </style>
@endpush

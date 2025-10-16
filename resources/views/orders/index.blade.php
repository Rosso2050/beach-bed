@extends('layouts.app')

@section('title', 'الطلبات - نظام إدارة الشركة')

@section('page-header')
    <div class="page-title">
        <h1><i class="fas fa-shopping-cart"></i> إدارة الطلبات</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" style="color: rgba(255,255,255,0.8);">الرئيسية</a></li>
                <li class="breadcrumb-item active" aria-current="page">الطلبات</li>
            </ol>
        </nav>
    </div>
@endsection

@section('content')
    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-right-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col me-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                إجمالي الطلبات
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $orders_stats['total'] ?? 0 }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-shopping-cart fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-right-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col me-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                تحت الإنتاج
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $orders_stats['in_production'] ?? 0 }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-cogs fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-right-info shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col me-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                جاهز للتسليم
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $orders_stats['ready_for_delivery'] ?? 0 }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-truck fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-right-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col me-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                تم التسليم
                            </div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $orders_stats['delivered'] ?? 0 }}</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('orders.index') }}">
                <div class="row">
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label for="search" class="form-label">البحث</label>
                            <input type="text" class="form-control" id="search" name="search"
                                   value="{{ request('search') }}" placeholder="رقم الطلب أو اسم العميل...">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="mb-3">
                            <label for="status" class="form-label">الحالة</label>
                            <select class="form-select" id="status" name="status">
                                <option value="">جميع الحالات</option>
                                <option value="in_production" {{ request('status') == 'in_production' ? 'selected' : '' }}>تحت الإنتاج</option>
                                <option value="ready_for_delivery" {{ request('status') == 'ready_for_delivery' ? 'selected' : '' }}>جاهز للتسليم</option>
                                <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>تم التسليم</option>
                                <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>ملغي</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="mb-3">
                            <label for="date_from" class="form-label">من تاريخ</label>
                            <input type="date" class="form-control" id="date_from" name="date_from"
                                   value="{{ request('date_from') }}">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="mb-3">
                            <label for="date_to" class="form-label">إلى تاريخ</label>
                            <input type="date" class="form-control" id="date_to" name="date_to"
                                   value="{{ request('date_to') }}">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="mb-3">
                            <label for="sales_rep" class="form-label">مندوب المبيعات</label>
                            <select class="form-select" id="sales_rep" name="sales_rep_id">
                                <option value="">جميع المندوبين</option>
                                @foreach($sales_reps as $rep)
                                    <option value="{{ $rep->id }}" {{ request('sales_rep_id') == $rep->id ? 'selected' : '' }}>
                                        {{ $rep->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-1">
                        <div class="mb-3">
                            <label class="form-label">&nbsp;</label>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-outline-primary">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Orders Table -->
    <div class="card shadow">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">قائمة الطلبات</h6>
            <div>
                <button class="btn btn-sm btn-outline-success" data-export="csv">
                    <i class="fas fa-file-csv me-1"></i>
                    تصدير CSV
                </button>
                <button class="btn btn-sm btn-outline-primary" data-print>
                    <i class="fas fa-print me-1"></i>
                    طباعة
                </button>
            </div>
        </div>
        <div class="card-body">
            @if($orders->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered" width="100%" cellspacing="0">
                        <thead>
                        <tr>
                            <th>رقم الطلب</th>
                            <th>العميل</th>
                            <th>مندوب المبيعات</th>
                            <th>القيمة الإجمالية</th>
                            <th>المدفوع</th>
                            <th>المتبقي</th>
                            <th>الحالة</th>
                            <th>تاريخ التسليم</th>
                            <th>تاريخ الإنشاء</th>
                            <th>الإجراءات</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($orders as $order)
                            <tr data-order-id="{{ $order->id }}">
                                <td>
                                    <strong>{{ $order->order_number }}</strong>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm bg-{{ $order->client->client_type == 'company' ? 'info' : 'secondary' }} rounded-circle d-flex align-items-center justify-content-center me-2">
                                            <i class="fas fa-{{ $order->client->client_type == 'company' ? 'building' : 'user' }} text-white"></i>
                                        </div>
                                        <div>
                                            <strong>{{ $order->client->name }}</strong>
                                            <br><small class="text-muted">{{ $order->client->phone }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $order->salesRep->name }}</td>
                                <td><strong>{{ number_format($order->total_amount, 2) }} ج.م</strong></td>
                                <td class="text-success">{{ number_format($order->paid_amount, 2) }} ج.م</td>
                                <td class="text-danger">{{ number_format($order->outstanding_amount, 2) }} ج.م</td>
                                <td>
                                <span class="badge order-status bg-{{
                                    $order->status == 'delivered' ? 'success' :
                                    ($order->status == 'ready_for_delivery' ? 'primary' :
                                    ($order->status == 'in_production' ? 'info' : 
                                    ($order->status == 'pending' ? 'warning' : 'danger')))
                                }}">
                                    {{ $order->status_name }}
                                </span>
                                </td>
                                <td>
                                    @if($order->delivery_date)
                                        {{ $order->delivery_date->format('Y/m/d') }}
                                    @else
                                        <span class="text-muted">غير محدد</span>
                                    @endif
                                </td>
                                <td>{{ $order->created_at->format('Y/m/d') }}</td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-outline-info" title="عرض">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('orders.edit', $order) }}" class="btn btn-sm btn-outline-primary" title="تعديل">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        @if($order->outstanding_amount > 0)
                                            <a href="{{ route('payments.create', ['order_id' => $order->id]) }}"
                                               class="btn btn-sm btn-outline-success" title="إضافة دفعة">
                                                <i class="fas fa-money-bill-wave"></i>
                                            </a>
                                        @endif
                                        <a href="{{ route('orders.payments', $order) }}"
                                           class="btn btn-sm btn-outline-secondary" title="عرض الدفعات">
                                            <i class="fas fa-list"></i>
                                        </a>
                                        @if($order->status != 'delivered')
                                            <div class="btn-group" role="group">
                                                <button type="button" class="btn btn-sm btn-outline-warning dropdown-toggle"
                                                        data-bs-toggle="dropdown" title="تغيير الحالة">
                                                    <i class="fas fa-exchange-alt"></i>
                                                </button>
                                                <ul class="dropdown-menu">
                                                    @if($order->status != 'ready_for_delivery')
                                                        <li>
                                                            <a class="dropdown-item" href="#" onclick="updateOrderStatus({{ $order->id }}, 'ready_for_delivery')">
                                                                جاهز للتسليم
                                                            </a>
                                                        </li>
                                                    @endif
                                                    @if($order->status != 'delivered')
                                                        <li>
                                                            <a class="dropdown-item" href="#" onclick="updateOrderStatus({{ $order->id }}, 'delivered')">
                                                                تم التسليم
                                                            </a>
                                                        </li>
                                                    @endif
                                                </ul>
                                            </div>
                                        @endif
                                        <button type="button" class="btn btn-sm btn-outline-danger"
                                                onclick="confirmDelete({{ $order->id }})" title="حذف">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-4">
                    {{ $orders->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">لا توجد طلبات</h5>
                    <p class="text-muted">لم يتم العثور على أي طلبات. قم بإضافة طلب جديد للبدء.</p>
                    <a href="{{ route('orders.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>
                        إضافة طلب جديد
                    </a>
                </div>
            @endif
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // Show notification function
        function showNotification(message, type = 'info') {
            const alertClass = type === 'success' ? 'alert-success' : 
                              type === 'error' ? 'alert-danger' : 
                              type === 'warning' ? 'alert-warning' : 'alert-info';
            
            const alertHtml = `
                <div class="alert ${alertClass} alert-dismissible fade show position-fixed" 
                     style="top: 20px; right: 20px; z-index: 9999; min-width: 300px;" role="alert">
                    <i class="fas ${type === 'success' ? 'fa-check-circle' : 
                                   type === 'error' ? 'fa-exclamation-triangle' : 
                                   type === 'warning' ? 'fa-exclamation-circle' : 'fa-info-circle'} me-2"></i>
                    ${message}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            `;
            
            document.body.insertAdjacentHTML('afterbegin', alertHtml);
            
            // Auto dismiss after 5 seconds
            setTimeout(() => {
                const alert = document.querySelector('.alert');
                if (alert) {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                }
            }, 5000);
        }

        function updateOrderStatus(orderId, status) {
            if (confirm('هل أنت متأكد من تغيير حالة الطلب؟')) {
                fetch(`/api/orders/${orderId}/status`, {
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
                            
                            // Update the status in the table without full page reload
                            const statusCell = document.querySelector(`tr[data-order-id="${orderId}"] .order-status`);
                            if (statusCell) {
                                const statusLabels = {
                                    'pending': 'في الانتظار',
                                    'in_production': 'قيد الإنتاج',
                                    'ready_for_delivery': 'جاهز للتسليم',
                                    'delivered': 'تم التسليم',
                                    'cancelled': 'ملغي'
                                };
                                
                                const statusClasses = {
                                    'pending': 'bg-warning',
                                    'in_production': 'bg-info',
                                    'ready_for_delivery': 'bg-primary',
                                    'delivered': 'bg-success',
                                    'cancelled': 'bg-danger'
                                };
                                
                                statusCell.className = `badge ${statusClasses[status]} order-status`;
                                statusCell.textContent = statusLabels[status];
                            }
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

        function confirmDelete(orderId) {
            if (confirm('هل أنت متأكد من حذف هذا الطلب؟ لا يمكن التراجع عن هذا الإجراء.')) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.action = `/orders/${orderId}`;
                form.innerHTML = `
            @csrf
                @method('DELETE')
                `;
                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>
@endpush

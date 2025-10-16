@extends('layouts.app')

@section('title', 'العملاء - نظام إدارة الشركة')

@section('page-header')
    <div class="page-title">
        <h1><i class="fas fa-users"></i> إدارة العملاء</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}" style="color: rgba(255,255,255,0.8);">الرئيسية</a></li>
                <li class="breadcrumb-item active" aria-current="page">العملاء</li>
            </ol>
        </nav>
    </div>
@endsection

@section('content')
    <!-- Filters -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('clients.index') }}">
                <div class="row">
                    <div class="col-md-4">
                        <div class="mb-3">
                            <label for="search" class="form-label">البحث</label>
                            <input type="text" class="form-control" id="search" name="search"
                                   value="{{ request('search') }}" placeholder="اسم العميل أو رقم الهاتف...">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label for="client_type" class="form-label">نوع العميل</label>
                            <select class="form-select" id="client_type" name="client_type">
                                <option value="">جميع الأنواع</option>
                                <option value="individual" {{ request('client_type') == 'individual' ? 'selected' : '' }}>فرد</option>
                                <option value="company" {{ request('client_type') == 'company' ? 'selected' : '' }}>شركة</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label for="status" class="form-label">الحالة</label>
                            <select class="form-select" id="status" name="status">
                                <option value="">جميع الحالات</option>
                                <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>نشط</option>
                                <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>غير نشط</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="mb-3">
                            <label class="form-label">&nbsp;</label>
                            <div class="d-grid">
                                <button type="submit" class="btn btn-outline-primary">
                                    <i class="fas fa-search me-1"></i>
                                    بحث
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Clients Table -->
    <div class="card shadow">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">قائمة العملاء</h6>
        </div>
        <div class="card-body">
            @if($clients->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                        <tr>
                            <th>الاسم</th>
                            <th>النوع</th>
                            <th>الهاتف</th>
                            <th>البريد الإلكتروني</th>
                            <th>عدد الطلبات</th>
                            <th>إجمالي العقود</th>
                            <th>المدفوع</th>
                            <th>المتبقي</th>
                            <th>الحالة</th>
                            <th>الإجراءات</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($clients as $client)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-sm bg-primary rounded-circle d-flex align-items-center justify-content-center me-2">
                                            <i class="fas fa-{{ $client->client_type == 'company' ? 'building' : 'user' }} text-white"></i>
                                        </div>
                                        <div>
                                            <strong>{{ $client->name }}</strong>
                                            @if($client->address)
                                                <br><small class="text-muted">{{ Str::limit($client->address, 30) }}</small>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td>
                                <span class="badge bg-{{ $client->client_type == 'company' ? 'info' : 'secondary' }}">
                                    {{ $client->client_type_name }}
                                </span>
                                </td>
                                <td>{{ $client->phone }}</td>
                                <td>{{ $client->email ?? '-' }}</td>
                                <td>
                                    <span class="badge bg-primary">{{ $client->orders_count }}</span>
                                </td>
                                <td>{{ number_format($client->total_contracts, 2) }} ج.م</td>
                                <td class="text-success">{{ number_format($client->paid_amount, 2) }} ج.م</td>
                                <td class="text-danger">{{ number_format($client->outstanding_amount, 2) }} ج.م</td>
                                <td>
                                <span class="badge bg-{{ $client->is_active ? 'success' : 'danger' }}">
                                    {{ $client->is_active ? 'نشط' : 'غير نشط' }}
                                </span>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="{{ route('clients.show', $client) }}" class="btn btn-sm btn-outline-info" title="عرض">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('clients.edit', $client) }}" class="btn btn-sm btn-outline-primary" title="تعديل">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-outline-danger"
                                                onclick="confirmDelete({{ $client->id }})" title="حذف">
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
                    {{ $clients->links() }}
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-users fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">لا توجد عملاء</h5>
                    <p class="text-muted">لم يتم العثور على أي عملاء. قم بإضافة عميل جديد للبدء.</p>
                    <a href="{{ route('clients.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>
                        إضافة عميل جديد
                    </a>
                </div>
            @endif
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">تأكيد الحذف</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    هل أنت متأكد من حذف هذا العميل؟ لا يمكن التراجع عن هذا الإجراء.
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <form id="deleteForm" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">حذف</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function confirmDelete(clientId) {
            const deleteForm = document.getElementById('deleteForm');
            deleteForm.action = `/clients/${clientId}`;

            const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
            deleteModal.show();
        }
    </script>
@endpush

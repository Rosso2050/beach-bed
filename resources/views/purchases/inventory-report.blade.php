@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>تقرير المخزون</h4>
                    <div>
                        <a href="{{ route('purchases.index') }}" class="btn btn-secondary">العودة للمشتريات</a>
                        <button onclick="window.print()" class="btn btn-primary">طباعة</button>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <div class="alert alert-info">
                                <strong>تاريخ التقرير:</strong> {{ now()->format('Y-m-d H:i:s') }}
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>اسم المنتج</th>
                                    <th>الوحدة</th>
                                    <th>الكمية المتاحة</th>
                                    <th>سعر الوحدة</th>
                                    <th>إجمالي القيمة</th>
                                    <th>آخر تحديث</th>
                                    <th>الحالة</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $totalValue = 0;
                                @endphp
                                @forelse($inventory as $item)
                                    @php
                                        $itemValue = $item['quantity'] * $item['unit_price'];
                                        $totalValue += $itemValue;
                                        $status = '';
                                        $statusClass = '';
                                        
                                        if ($item['quantity'] <= 0) {
                                            $status = 'نفد المخزون';
                                            $statusClass = 'badge-danger';
                                        } elseif ($item['quantity'] <= 10) {
                                            $status = 'مخزون منخفض';
                                            $statusClass = 'badge-warning';
                                        } else {
                                            $status = 'متوفر';
                                            $statusClass = 'badge-success';
                                        }
                                    @endphp
                                    <tr>
                                        <td>{{ $item['product_name'] }}</td>
                                        <td>{{ $item['unit'] ?? 'قطعة' }}</td>
                                        <td>{{ number_format($item['quantity'], 2) }}</td>
                                        <td>{{ number_format($item['unit_price'], 2) }} ج.م</td>
                                        <td>{{ number_format($itemValue, 2) }} ج.م</td>
                                        <td>{{ $item['last_updated'] ?? '-' }}</td>
                                        <td>
                                            <span class="badge {{ $statusClass }}">{{ $status }}</span>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">لا توجد عناصر في المخزون</td>
                                    </tr>
                                @endforelse
                            </tbody>
                            @if(count($inventory) > 0)
                                <tfoot>
                                    <tr class="table-info">
                                        <th colspan="4">الإجمالي</th>
                                        <th>{{ number_format($totalValue, 2) }} ج.م</th>
                                        <th colspan="2"></th>
                                    </tr>
                                </tfoot>
                            @endif
                        </table>
                    </div>

                    @if(count($inventory) > 0)
                        <div class="row mt-4">
                            <div class="col-md-12">
                                <div class="card">
                                    <div class="card-header">
                                        <h5>ملخص المخزون</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-3">
                                                <div class="text-center">
                                                    <h4 class="text-primary">{{ count($inventory) }}</h4>
                                                    <p>إجمالي المنتجات</p>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="text-center">
                                                    <h4 class="text-success">{{ number_format($totalValue, 2) }}</h4>
                                                    <p>إجمالي قيمة المخزون (ج.م)</p>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="text-center">
                                                    <h4 class="text-warning">{{ collect($inventory)->where('quantity', '<=', 10)->where('quantity', '>', 0)->count() }}</h4>
                                                    <p>منتجات بمخزون منخفض</p>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="text-center">
                                                    <h4 class="text-danger">{{ collect($inventory)->where('quantity', '<=', 0)->count() }}</h4>
                                                    <p>منتجات نفد مخزونها</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
@media print {
    .btn, .card-header .btn {
        display: none !important;
    }
}
</style>
@endsection
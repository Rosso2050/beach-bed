@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>تقرير الأجور الشهرية - {{ $month }}/{{ $year }}</h4>
                    <a href="{{ route('workers.index') }}" class="btn btn-secondary">العودة للقائمة</a>
                </div>

                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-12">
                            <form method="GET" class="form-inline">
                                <div class="form-group mr-3">
                                    <label for="month" class="mr-2">الشهر:</label>
                                    <select name="month" id="month" class="form-control">
                                        @for($i = 1; $i <= 12; $i++)
                                            <option value="{{ $i }}" {{ $month == $i ? 'selected' : '' }}>
                                                {{ $i }}
                                            </option>
                                        @endfor
                                    </select>
                                </div>
                                <div class="form-group mr-3">
                                    <label for="year" class="mr-2">السنة:</label>
                                    <select name="year" id="year" class="form-control">
                                        @for($i = date('Y') - 2; $i <= date('Y') + 1; $i++)
                                            <option value="{{ $i }}" {{ $year == $i ? 'selected' : '' }}>
                                                {{ $i }}
                                            </option>
                                        @endfor
                                    </select>
                                </div>
                                <button type="submit" class="btn btn-primary">عرض</button>
                            </form>
                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="card bg-success text-white">
                                <div class="card-body">
                                    <h5>إجمالي الأجور</h5>
                                    <h3>{{ number_format($totalWages, 2) }} ج.م</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card bg-info text-white">
                                <div class="card-body">
                                    <h5>إجمالي أيام العمل</h5>
                                    <h3>{{ $totalWorkingDays }}</h3>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>اسم العامل</th>
                                    <th>نوع العمل</th>
                                    <th>أيام العمل</th>
                                    <th>إجمالي الأجور</th>
                                    <th>متوسط الأجر اليومي</th>
                                    <th>الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($monthlyData as $data)
                                    <tr>
                                        <td>{{ $data['worker']->name }}</td>
                                        <td>{{ $data['worker']->job_type }}</td>
                                        <td>{{ $data['working_days'] }}</td>
                                        <td>{{ number_format($data['total_wages'], 2) }} ج.م</td>
                                        <td>{{ number_format($data['avg_daily_wage'], 2) }} ج.م</td>
                                        <td>
                                            <a href="{{ route('workers.show', $data['worker']) }}" class="btn btn-sm btn-info">عرض</a>
                                            <a href="{{ route('workers.attendance', ['worker' => $data['worker'], 'month' => $month, 'year' => $year]) }}" class="btn btn-sm btn-primary">الحضور</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">لا توجد بيانات أجور لهذا الشهر</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
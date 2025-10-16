@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>إضافة ساعات عمل متعددة</h4>
                    <div>
                        <a href="{{ route('worker-hours.create') }}" class="btn btn-outline-primary">إضافة فردية</a>
                        <a href="{{ route('worker-hours.index') }}" class="btn btn-secondary">العودة للقائمة</a>
                    </div>
                </div>

                <div class="card-body">
                    @if($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if(session('skipped') && count(session('skipped')) > 0)
                        <div class="alert alert-warning">
                            <strong>تم تخطي السجلات التالية (موجودة مسبقاً):</strong>
                            <ul class="mb-0 mt-2">
                                @foreach(session('skipped') as $skipped)
                                    <li>{{ $skipped }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('worker-hours.bulk-store') }}" method="POST">
                        @csrf

                        <div class="row mb-4">
                            <div class="col-md-4">
                                <label for="work_date" class="form-label">تاريخ العمل <span class="text-danger">*</span></label>
                                <input type="date" name="work_date" id="work_date" 
                                       class="form-control @error('work_date') is-invalid @enderror" 
                                       value="{{ old('work_date', request('date', date('Y-m-d'))) }}" required>
                                @error('work_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-4">
                                <label for="default_start_time" class="form-label">وقت البداية الافتراضي</label>
                                <input type="time" id="default_start_time" class="form-control" value="08:00">
                            </div>

                            <div class="col-md-4">
                                <label for="default_end_time" class="form-label">وقت النهاية الافتراضي</label>
                                <input type="time" id="default_end_time" class="form-control" value="17:00">
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-12">
                                <div class="d-flex justify-content-between align-items-center">
                                    <h5>العمال</h5>
                                    <div>
                                        <button type="button" class="btn btn-sm btn-outline-success" onclick="selectAll()">تحديد الكل</button>
                                        <button type="button" class="btn btn-sm btn-outline-warning" onclick="deselectAll()">إلغاء التحديد</button>
                                        <button type="button" class="btn btn-sm btn-outline-info" onclick="fillDefaults()">ملء الأوقات الافتراضية</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead class="table-light">
                                    <tr>
                                        <th width="5%">
                                            <input type="checkbox" id="select_all" onchange="toggleAll(this)">
                                        </th>
                                        <th width="20%">العامل</th>
                                        <th width="15%">الحالة</th>
                                        <th width="12%">وقت البداية</th>
                                        <th width="12%">وقت النهاية</th>
                                        <th width="10%">ساعات العمل</th>
                                        <th width="12%">المعدل/ساعة</th>
                                        <th width="14%">ملاحظات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($workers as $index => $worker)
                                        <tr class="worker-row" data-worker-id="{{ $worker->id }}">
                                            <td>
                                                <input type="checkbox" name="workers[{{ $index }}][selected]" 
                                                       class="worker-checkbox" value="1" 
                                                       {{ old("workers.{$index}.selected") ? 'checked' : '' }}>
                                                <input type="hidden" name="workers[{{ $index }}][worker_id]" value="{{ $worker->id }}">
                                            </td>
                                            <td>
                                                <strong>{{ $worker->name }}</strong><br>
                                                <small class="text-muted">{{ $worker->job_type_name }}</small>
                                            </td>
                                            <td>
                                                <select name="workers[{{ $index }}][status]" class="form-select form-select-sm status-select">
                                                    <option value="present" {{ old("workers.{$index}.status") == 'present' ? 'selected' : '' }}>حاضر</option>
                                                    <option value="absent" {{ old("workers.{$index}.status") == 'absent' ? 'selected' : '' }}>غائب</option>
                                                    <option value="partial" {{ old("workers.{$index}.status") == 'partial' ? 'selected' : '' }}>حضور جزئي</option>
                                                </select>
                                            </td>
                                            <td>
                                                <input type="time" name="workers[{{ $index }}][start_time]" 
                                                       class="form-control form-control-sm start-time" 
                                                       value="{{ old("workers.{$index}.start_time") }}">
                                            </td>
                                            <td>
                                                <input type="time" name="workers[{{ $index }}][end_time]" 
                                                       class="form-control form-control-sm end-time" 
                                                       value="{{ old("workers.{$index}.end_time") }}">
                                            </td>
                                            <td>
                                                <input type="number" name="workers[{{ $index }}][hours_worked]" 
                                                       class="form-control form-control-sm hours-worked" 
                                                       value="{{ old("workers.{$index}.hours_worked") }}" 
                                                       step="0.25" min="0" max="24">
                                            </td>
                                            <td>
                                                <input type="number" name="workers[{{ $index }}][hourly_rate]" 
                                                       class="form-control form-control-sm" 
                                                       value="{{ old("workers.{$index}.hourly_rate") }}" 
                                                       placeholder="{{ $worker->hourly_rate }}" 
                                                       step="0.01" min="0">
                                            </td>
                                            <td>
                                                <input type="text" name="workers[{{ $index }}][notes]" 
                                                       class="form-control form-control-sm" 
                                                       value="{{ old("workers.{$index}.notes") }}">
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="d-flex justify-content-between mt-4">
                            <a href="{{ route('worker-hours.index') }}" class="btn btn-secondary">إلغاء</a>
                            <button type="submit" class="btn btn-primary">حفظ السجلات المحددة</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Handle status changes for each worker
    document.querySelectorAll('.status-select').forEach(function(select) {
        select.addEventListener('change', function() {
            const row = this.closest('.worker-row');
            const timeInputs = row.querySelectorAll('.start-time, .end-time, .hours-worked');
            
            if (this.value === 'absent') {
                timeInputs.forEach(input => {
                    input.disabled = true;
                    input.value = '';
                });
            } else {
                timeInputs.forEach(input => {
                    input.disabled = false;
                });
            }
        });
    });

    // Calculate hours when start/end time changes
    document.querySelectorAll('.start-time, .end-time').forEach(function(input) {
        input.addEventListener('change', function() {
            const row = this.closest('.worker-row');
            const startTime = row.querySelector('.start-time').value;
            const endTime = row.querySelector('.end-time').value;
            const hoursWorked = row.querySelector('.hours-worked');
            
            if (startTime && endTime) {
                const start = new Date('2000-01-01 ' + startTime);
                const end = new Date('2000-01-01 ' + endTime);
                
                if (end > start) {
                    const diffMs = end - start;
                    const diffHours = diffMs / (1000 * 60 * 60);
                    hoursWorked.value = diffHours.toFixed(2);
                }
            }
        });
    });
});

function toggleAll(checkbox) {
    const checkboxes = document.querySelectorAll('.worker-checkbox');
    checkboxes.forEach(cb => cb.checked = checkbox.checked);
}

function selectAll() {
    const checkboxes = document.querySelectorAll('.worker-checkbox');
    checkboxes.forEach(cb => cb.checked = true);
    document.getElementById('select_all').checked = true;
}

function deselectAll() {
    const checkboxes = document.querySelectorAll('.worker-checkbox');
    checkboxes.forEach(cb => cb.checked = false);
    document.getElementById('select_all').checked = false;
}

function fillDefaults() {
    const defaultStart = document.getElementById('default_start_time').value;
    const defaultEnd = document.getElementById('default_end_time').value;
    
    if (!defaultStart || !defaultEnd) {
        alert('يرجى تحديد الأوقات الافتراضية أولاً');
        return;
    }
    
    document.querySelectorAll('.worker-row').forEach(function(row) {
        const checkbox = row.querySelector('.worker-checkbox');
        const statusSelect = row.querySelector('.status-select');
        
        if (checkbox.checked && statusSelect.value !== 'absent') {
            const startTime = row.querySelector('.start-time');
            const endTime = row.querySelector('.end-time');
            const hoursWorked = row.querySelector('.hours-worked');
            
            startTime.value = defaultStart;
            endTime.value = defaultEnd;
            
            // Calculate hours
            const start = new Date('2000-01-01 ' + defaultStart);
            const end = new Date('2000-01-01 ' + defaultEnd);
            
            if (end > start) {
                const diffMs = end - start;
                const diffHours = diffMs / (1000 * 60 * 60);
                hoursWorked.value = diffHours.toFixed(2);
            }
        }
    });
}
</script>
@endsection
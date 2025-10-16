@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>تعديل ساعات العمل</h4>
                    <div>
                        <a href="{{ route('worker-hours.show', $workerHour) }}" class="btn btn-outline-info">عرض</a>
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

                    <form action="{{ route('worker-hours.update', $workerHour) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="worker_id" class="form-label">العامل <span class="text-danger">*</span></label>
                                    <select name="worker_id" id="worker_id" class="form-select @error('worker_id') is-invalid @enderror" required>
                                        <option value="">اختر العامل</option>
                                        @foreach($workers as $worker)
                                            <option value="{{ $worker->id }}" 
                                                {{ old('worker_id', $workerHour->worker_id) == $worker->id ? 'selected' : '' }}
                                                data-hourly-rate="{{ $worker->hourly_rate }}">
                                                {{ $worker->name }} - {{ $worker->job_type_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('worker_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="work_date" class="form-label">تاريخ العمل <span class="text-danger">*</span></label>
                                    <input type="date" name="work_date" id="work_date" 
                                           class="form-control @error('work_date') is-invalid @enderror" 
                                           value="{{ old('work_date', $workerHour->work_date->format('Y-m-d')) }}" required>
                                    @error('work_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="status" class="form-label">الحالة <span class="text-danger">*</span></label>
                                    <select name="status" id="status" class="form-select @error('status') is-invalid @enderror" required>
                                        <option value="present" {{ old('status', $workerHour->status) == 'present' ? 'selected' : '' }}>حاضر</option>
                                        <option value="absent" {{ old('status', $workerHour->status) == 'absent' ? 'selected' : '' }}>غائب</option>
                                        <option value="partial" {{ old('status', $workerHour->status) == 'partial' ? 'selected' : '' }}>حضور جزئي</option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="start_time" class="form-label">وقت البداية</label>
                                    <input type="time" name="start_time" id="start_time" 
                                           class="form-control @error('start_time') is-invalid @enderror" 
                                           value="{{ old('start_time', $workerHour->start_time ? $workerHour->start_time->format('H:i') : '') }}">
                                    @error('start_time')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label for="end_time" class="form-label">وقت النهاية</label>
                                    <input type="time" name="end_time" id="end_time" 
                                           class="form-control @error('end_time') is-invalid @enderror" 
                                           value="{{ old('end_time', $workerHour->end_time ? $workerHour->end_time->format('H:i') : '') }}">
                                    @error('end_time')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="hours_worked" class="form-label">ساعات العمل</label>
                                    <input type="number" name="hours_worked" id="hours_worked" 
                                           class="form-control @error('hours_worked') is-invalid @enderror" 
                                           value="{{ old('hours_worked', $workerHour->hours_worked) }}" 
                                           step="0.25" min="0" max="24">
                                    <div class="form-text">سيتم حساب الساعات تلقائياً من أوقات البداية والنهاية</div>
                                    @error('hours_worked')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="hourly_rate" class="form-label">المعدل بالساعة (ج.م)</label>
                                    <input type="number" name="hourly_rate" id="hourly_rate" 
                                           class="form-control @error('hourly_rate') is-invalid @enderror" 
                                           value="{{ old('hourly_rate', $workerHour->hourly_rate) }}" 
                                           step="0.01" min="0">
                                    <div class="form-text">اتركه فارغاً لاستخدام المعدل الافتراضي للعامل</div>
                                    @error('hourly_rate')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="notes" class="form-label">ملاحظات</label>
                            <textarea name="notes" id="notes" class="form-control @error('notes') is-invalid @enderror" 
                                      rows="3">{{ old('notes', $workerHour->notes) }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        @if($workerHour->total_amount > 0)
                            <div class="alert alert-info">
                                <strong>المبلغ الإجمالي الحالي:</strong> {{ number_format($workerHour->total_amount, 2) }} ج.م
                            </div>
                        @endif

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('worker-hours.index') }}" class="btn btn-secondary">إلغاء</a>
                            <button type="submit" class="btn btn-primary">تحديث</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const workerSelect = document.getElementById('worker_id');
    const hourlyRateInput = document.getElementById('hourly_rate');
    const startTimeInput = document.getElementById('start_time');
    const endTimeInput = document.getElementById('end_time');
    const hoursWorkedInput = document.getElementById('hours_worked');
    const statusSelect = document.getElementById('status');

    // Update hourly rate when worker changes
    workerSelect.addEventListener('change', function() {
        const selectedOption = this.options[this.selectedIndex];
        if (selectedOption.dataset.hourlyRate) {
            hourlyRateInput.placeholder = selectedOption.dataset.hourlyRate + ' ج.م (افتراضي)';
        }
    });

    // Set initial placeholder
    const initialOption = workerSelect.options[workerSelect.selectedIndex];
    if (initialOption && initialOption.dataset.hourlyRate) {
        hourlyRateInput.placeholder = initialOption.dataset.hourlyRate + ' ج.م (افتراضي)';
    }

    // Calculate hours when start/end time changes
    function calculateHours() {
        if (startTimeInput.value && endTimeInput.value) {
            const start = new Date('2000-01-01 ' + startTimeInput.value);
            const end = new Date('2000-01-01 ' + endTimeInput.value);
            
            if (end > start) {
                const diffMs = end - start;
                const diffHours = diffMs / (1000 * 60 * 60);
                hoursWorkedInput.value = diffHours.toFixed(2);
            }
        }
    }

    startTimeInput.addEventListener('change', calculateHours);
    endTimeInput.addEventListener('change', calculateHours);

    // Handle status changes
    statusSelect.addEventListener('change', function() {
        const timeInputs = [startTimeInput, endTimeInput, hoursWorkedInput];
        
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

    // Initialize status-based field states
    if (statusSelect.value === 'absent') {
        const timeInputs = [startTimeInput, endTimeInput, hoursWorkedInput];
        timeInputs.forEach(input => {
            input.disabled = true;
        });
    }
});
</script>
@endsection
@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4>تعديل بيانات العامل</h4>
                    <a href="{{ route('workers.index') }}" class="btn btn-secondary">العودة للقائمة</a>
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('workers.update', $worker) }}">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="name" class="form-label">الاسم <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                           id="name" name="name" value="{{ old('name', $worker->name) }}" required>
                                    @error('name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="phone" class="form-label">رقم الهاتف</label>
                                    <input type="text" class="form-control @error('phone') is-invalid @enderror" 
                                           id="phone" name="phone" value="{{ old('phone', $worker->phone) }}">
                                    @error('phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="job_type" class="form-label">نوع العمل <span class="text-danger">*</span></label>
                                    <select class="form-select @error('job_type') is-invalid @enderror" id="job_type" name="job_type" required>
                                        <option value="">اختر نوع العمل</option>
                                        <option value="carpenter" {{ old('job_type', $worker->job_type) == 'carpenter' ? 'selected' : '' }}>نجار</option>
                                        <option value="blacksmith" {{ old('job_type', $worker->job_type) == 'blacksmith' ? 'selected' : '' }}>حداد</option>
                                        <option value="upholsterer" {{ old('job_type', $worker->job_type) == 'upholsterer' ? 'selected' : '' }}>منجد</option>
                                        <option value="tailor" {{ old('job_type', $worker->job_type) == 'tailor' ? 'selected' : '' }}>خياط</option>
                                        <option value="painter" {{ old('job_type', $worker->job_type) == 'painter' ? 'selected' : '' }}>دهان</option>
                                        <option value="helper" {{ old('job_type', $worker->job_type) == 'helper' ? 'selected' : '' }}>مساعد</option>
                                    </select>
                                    @error('job_type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="daily_wage" class="form-label">الأجر اليومي (ج.م) <span class="text-danger">*</span></label>
                                    <input type="number" step="0.01" min="0" class="form-control @error('daily_wage') is-invalid @enderror" 
                                           id="daily_wage" name="daily_wage" value="{{ old('daily_wage', $worker->daily_wage) }}" required>
                                    @error('daily_wage')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="working_days" class="form-label">أيام العمل في الشهر <span class="text-danger">*</span></label>
                                    <input type="number" min="1" max="31" class="form-control @error('working_days') is-invalid @enderror" 
                                           id="working_days" name="working_days" value="{{ old('working_days', $worker->working_days) }}" required>
                                    @error('working_days')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="hire_date" class="form-label">تاريخ التوظيف <span class="text-danger">*</span></label>
                                    <input type="date" class="form-control @error('hire_date') is-invalid @enderror" 
                                           id="hire_date" name="hire_date" value="{{ old('hire_date', $worker->hire_date->format('Y-m-d')) }}" required>
                                    @error('hire_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <div class="mb-3">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" 
                                               {{ old('is_active', $worker->is_active) ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_active">
                                            العامل نشط
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-12">
                                <div class="mb-3">
                                    <label for="notes" class="form-label">ملاحظات</label>
                                    <textarea class="form-control @error('notes') is-invalid @enderror" 
                                              id="notes" name="notes" rows="3">{{ old('notes', $worker->notes) }}</textarea>
                                    @error('notes')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('workers.show', $worker) }}" class="btn btn-secondary">إلغاء</a>
                            <button type="submit" class="btn btn-primary">تحديث البيانات</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
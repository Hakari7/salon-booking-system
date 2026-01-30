@extends(Auth::user()->role === 'superadmin' ? 'admin.master' : 'admin.adminmaster')

@section('content')
    <div class="container mt-5">
        <div class="card shadow">
            <div class="card-header text-white" style="background-color: var(--primary-color);">
                <h4 class="mb-0"><i class="bi bi-calendar-x"></i> Add Employee Day Off</h4>
            </div>
            <div class="card-body">
                <form action="{{route('admin.employee.dayoffupdate')}}" method="POST">
                    @csrf

                    <input type="text" name="dayoff_id" value="{{$dayoffs->dayoff_id}}" id="" hidden>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="employee_id" class="form-label">Employee</label>
                            <select name="employee_id" id="employee_id"
                                class="form-select @error('employee_id') is-invalid @enderror" required>
                                <option value="">Select Employee</option>
                                @foreach ($employees as $employee)
                                    <option value="{{ $employee->employee_id }}"
                                        {{ $dayoffs->employee_id == $employee->employee_id ? 'selected' : '' }}>
                                        {{ $employee->employee_name }}</option>
                                @endforeach
                            </select>
                            @error('employee_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="date" class="form-label">Date of Leave</label>
                            <input type="date" name="date" id="date"
                                class="form-control @error('date') is-invalid @enderror" value="{{ $dayoffs->date }}" required min="{{ date('Y-m-d') }}">
                            @error('date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="recurring" class="form-label">Is this Recurring?</label>
                            <select name="recurring" id="recurring" class="form-select">
                                <option {{ $dayoffs->recurring == 0 ? 'selected' : '' }} value="0">No
                                    (One-time)</option>
                                <option {{ $dayoffs->recurring == 1 ? 'selected' : '' }} value="1">Yes (Annual
                                    - Same date every year)</option>
                            </select>
                            <small class="text-muted">Use recurring for birthdays or holidays.</small>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="description" class="form-label">Reason</label>
                            <textarea name="description" id="description" class="form-control" rows="1"
                                placeholder="e.g. Personal leave, Sick day">{{ $dayoffs->description }}</textarea>
                        </div>
                    </div>

                    <hr>
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.employee.dayoffupdate') }}" class="btn btn-secondary">Back to List</a>
                        <button type="submit" class="btn text-white" style="background-color:var(--primary-color);">Confirm
                            Day Off</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

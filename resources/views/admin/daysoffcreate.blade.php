@extends(Auth::user()->role === 'superadmin' ? 'admin.master' : 'admin.adminmaster')

@section('content')
    <div class="container mt-5">
        <div class="card shadow">
            <div class="card-header text-white" style="background-color: var(--primary-color);">
                <h4 class="mb-0"><i class="bi bi-calendar-x"></i> Add Employee Day Off</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('admin.employee.storeDayOff') }}" method="POST">
                    @csrf

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="employee_id" class="form-label">Employee</label>
                            <select name="employee_id" id="employee_id"
                                class="form-select @error('employee_id') is-invalid @enderror" required>
                                <option value="">Select Employee</option>
                                @foreach ($employees as $employee)
                                    <option value="{{ $employee->employee_id }}">{{ $employee->employee_name }}</option>
                                @endforeach
                            </select>
                            @error('employee_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="date" class="form-label">Date of Leave</label>
                            <input type="date" name="date" id="date"
                                class="form-control @error('date') is-invalid @enderror" required min="{{ date('Y-m-d') }}">
                            @error('date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="recurring" class="form-label">Is this Recurring?</label>
                            <select name="recurring" id="recurring" class="form-select">
                                <option value="0">No (One-time)</option>
                                <option value="1">Yes (Annual - Same date every year)</option>
                            </select>
                            <small class="text-muted">Use recurring for birthdays or holidays.</small>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="description" class="form-label">Reason</label>
                            <textarea name="description" id="description" class="form-control" rows="1"
                                placeholder="e.g. Personal leave, Sick day"></textarea>
                        </div>
                    </div>

                    <hr>
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('admin.employee.employeelist') }}" class="btn btn-secondary">Back to List</a>
                        <button type="submit" class="btn text-white" style="background-color:var(--primary-color);">Confirm
                            Day Off</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div>
        <h3 class="mt-5 mb-4" style="color: var(--primary-color);">Employee Dayoff List</h3>
        <div class="table-responsive mb-5">
            <table class="table">
                <thead>
                    <tr class="table-danger table-striped">
                        <th class="py-3">No.</th>
                        <th class="py-3">Employee Name</th>
                        <th class="py-3">Date</th>
                        <th class="py-3">Recurring</th>
                        <th class="py-3">Description</th>
                        <th></th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>

                    @foreach ($dayoffs as $item)
                        <tr>
                            <td class="py-3">{{ $loop->iteration }}</td>
                            <td class=" py-3">{{ $item->employee_name }}</td>
                            <td class=" py-3">{{ $item->date }}</td>
                            <td class=" py-3">
                                @if ($item->recurring == 0)
                                    No (One-time)
                                @else
                                    Yes (Every Year)
                                @endif
                            </td>
                            <td class=" py-3">{{ $item->description }}</td>
                            <td class="py-3" style="width: 50px;">

                                <a href="{{ route('admin.employee.dayoffedit', $item->dayoff_id) }}">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                            </td>
                            <td class=" py-3"><a href="{{ route('admin.employee.dayoffdelete', $item->dayoff_id) }}"><i
                                        class="fa-solid fa-trash text-danger"></i></a></td>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection

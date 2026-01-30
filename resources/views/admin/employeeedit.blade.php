@extends(Auth::user()->role === 'superadmin' ? 'admin.master' : 'admin.adminmaster')

@section('content')
    <div>
        <h3 class="mb-5 ms-2 mt-4" style="color: var(--primary-color);">Edit Employee</h3>
        <div class="card mx-4 my-3">
            <form action="{{ route('admin.employee.update') }}" method="post" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="user_id" value="{{ $employees->user_id }}">
                <input type="hidden" name="employee_id" value="{{ $employees->employee_id }}">

                <div class="card-body">

                    <div class="row">
                        <div class="col">
                            <div class="mb-3">
                                <label class="form-label">Employee Name</label>
                                <input type="text" name="name" class="form-control"
                                    value="{{ $employees->employee_name }}" placeholder="Enter Employee Name...">
                                {{-- @error('name')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror --}}
                            </div>
                        </div>
                        <div class="col">
                            <div class="mb-3">
                                <label for="" class="form-label">Position</label>
                                <input type="text" name="position" class="form-control"
                                    value="{{ $employees->position }}" placeholder="Enter Position...">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col">
                            <div class="mb-3">
                                <label class="form-label">Note</label>
                                <input type="text" name="note" class="form-control" value="{{ $employees->note }}"
                                    placeholder="Note About Employee...">

                            </div>
                        </div>
                        <div class="col">
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="text" name="email" class="form-control"
                                    value="{{ $employees->user->email }}" placeholder="Enter Email...">

                            </div>
                        </div>
                    </div>
                    <div class="row mt-4">
                        <div class="col-12">
                            <label class="form-label fw-bold">Working Hours & Slots</label>
                            <hr>

                            @php
                                $days = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];
                            @endphp

                            @foreach ($days as $day)
    @php $slots = $workingHours[$day] ?? []; @endphp

    <div class="slot-container" data-day="{{ $day }}">
        @if(!empty($slots))
            @foreach($slots as $i => $slot)
                <div class="row mb-2 slot-row">
                    <div class="col-md-1 text-capitalize fw-bold">{{ $day }}</div>
                    <div class="col-md-5">
                        <input type="time" name="days[{{ $day }}][{{ $i }}][start]" value="{{ $slot['start'] }}" class="form-control">
                    </div>
                    <div class="col-md-5">
                        <input type="time" name="days[{{ $day }}][{{ $i }}][end]" value="{{ $slot['end'] }}" class="form-control">
                    </div>
                    <div class="col-md-1">
                        <button type="button" class="btn btn-danger remove-slot">−</button>
                    </div>
                </div>
            @endforeach
        @endif

        {{-- Always have one row for adding new slots --}}
        <div class="row mb-2 slot-row new-slot-row">
            <div class="col-md-1 text-capitalize fw-bold"></div>
            <div class="col-md-5">
                <input type="time" class="form-control">
            </div>
            <div class="col-md-5">
                <input type="time" class="form-control">
            </div>
            <div class="col-md-1">
                <button type="button" class="btn btn-success add-slot" data-day="{{ $day }}">+</button>
            </div>
        </div>
    </div>
@endforeach





                        </div>
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label">Slot Duration (Minutes)</label>
                            <select name="duration" class="form-select">
                                <option value="15" {{ $employees->duration == 15 ? 'selected' : '' }}>15 min</option>
                                <option value="30" {{ $employees->duration == 30 ? 'selected' : '' }}>30 min</option>
                                <option value="45" {{ $employees->duration == 45 ? 'selected' : '' }}>45 min</option>
                                <option value="60" {{ $employees->duration == 60 ? 'selected' : '' }}>60 min</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Break Time (Minutes)</label>
                            <select name="breaktime" class="form-select">
                                <option value="0" {{ $employees->breaktime == 0 ? 'selected' : '' }}>No Break</option>
                                <option value="5" {{ $employees->breaktime == 5 ? 'selected' : '' }}>5 min</option>
                                <option value="10" {{ $employees->breaktime == 10 ? 'selected' : '' }}>10 min</option>
                                <option value="15" {{ $employees->breaktime == 15 ? 'selected' : '' }}>15 min</option>
                                <option value="20" {{ $employees->breaktime == 20 ? 'selected' : '' }}>20 min</option>
                                <option value="25" {{ $employees->breaktime == 25 ? 'selected' : '' }}>25 min</option>
                                <option value="30" {{ $employees->breaktime == 30 ? 'selected' : '' }}>30 min</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <input type="submit" value="Save Employee Information"
                            class="btn btn-primary w-100 rounded shadow-sm"
                            style="background-color: var(--primary-color);color:var(--secondary-color); border-color:var(--primary-color);">

                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
       document.addEventListener('click', function(e) {
    if (e.target.classList.contains('add-slot')) {
        let day = e.target.dataset.day;
        let container = document.querySelector('.slot-container[data-day="' + day + '"]');

        // Count current rows that have a start input
        let index = container.querySelectorAll('input[name^="days[' + day + ']"]').length / 2;

        let row = `
            <div class="row mb-2 slot-row">
                <div class="col-md-1 text-capitalize fw-bold">${day}</div>
                <div class="col-md-5">
                    <input type="time" name="days[${day}][${index}][start]" class="form-control">
                </div>
                <div class="col-md-5">
                    <input type="time" name="days[${day}][${index}][end]" class="form-control">
                </div>
                <div class="col-md-1">
                    <button type="button" class="btn btn-danger remove-slot">−</button>
                </div>
            </div>
        `;

        container.insertAdjacentHTML('beforeend', row);
    }

    if (e.target.classList.contains('remove-slot')) {
        e.target.closest('.slot-row').remove();
    }
});

    </script>
@endsection

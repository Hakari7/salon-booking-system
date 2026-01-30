@extends(Auth::user()->role === 'superadmin' ? 'admin.master' : 'admin.adminmaster')

@section('content')
    <div>

        <h3 class="mb-5 ms-2 mt-4" style="color: var(--primary-color);">Add New Employee</h3>
        <div class="card mx-4 my-3">
            <form action="{{ route('admin.employee.create') }}" method="post" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="" value="">

                <div class="card-body">

                    <div class="row">
                        <div class="col">
                            <div class="mb-3">
                                <label class="form-label">Employee Name</label>
                                <input type="text" name="name" class="form-control @error('name')
                                    is-invalid
                                @enderror"
                                    placeholder="Enter Employee Name...">
                                @error('name')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                        <div class="col">
                            <div class="mb-3">
                                <label for="" class="form-label">Position</label>
                                <input type="text" name="position" class="form-control @error('position')
                                    is-invalid
                                @enderror" placeholder="Enter Position...">
                            @error('position')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col">
                            <div class="mb-3">
                                <label class="form-label">Note</label>
                                <input type="text" name="note" class="form-control"
                                    placeholder="Note About Employee...">

                            </div>
                        </div>
                        <div class="col">
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="text" name="email" class="form-control @error('email')
                                   is-invalid
                                @enderror" placeholder="Enter Email...">
                                @error('name')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col">
                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input type="text" name="password" class="form-control @error('password')
                                   is-invalid
                                @enderror" placeholder="Enter Password...">
                                @error('password')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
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
                                <div class="mb-3">
                                    <div class="row align-items-center">
                                        <div class="col-md-2 text-capitalize fw-bold">
                                            {{ $day }}
                                        </div>

                                        <div class="col-md-8">
                                            <div class="slot-container" data-day="{{ $day }}">
                                                <div class="row mb-2 slot-row">
                                                    <div class="col-md-5">
                                                        <input type="time" name="days[{{ $day }}][0][start]"
                                                            class="form-control">
                                                    </div>

                                                    <div class="col-md-5">
                                                        <input type="time" name="days[{{ $day }}][0][end]"
                                                            class="form-control">
                                                    </div>

                                                    <div class="col-md-2">
                                                        <button type="button" class="btn btn-success add-slot"
                                                            data-day="{{ $day }}">
                                                            +
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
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
                                <option value="15">15 min</option>
                                <option value="30" selected>30 min</option>
                                <option value="45">45 min</option>
                                <option value="60">60 min</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Break Time (Minutes)</label>
                            <select name="breaktime" class="form-select">
                                <option value="0">No Break</option>
                                <option value="5">5 min</option>
                                <option value="10">10 min</option>
                                <option value="15">15 min</option>
                                <option value="20">20 min</option>
                                <option value="25">25 min</option>
                                <option value="30">30 min</option>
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

    {{-- Employee List --}}

    <div>
        <h3 class="mt-5 mb-4" style="color: var(--primary-color);">Employee List</h3>
        <div class="table-responsive mb-5">
            <table class="table">
                <thead>
                    <tr class="table-danger table-striped">
                        <th class="py-3">No.</th>
                        <th class="py-3">Image</th>
                        <th class="py-3">Employee Name</th>
                        <th class="py-3">Position</th>
                        <th class="py-3">Email</th>
                        <th class="py-3">Phone</th>
                        <th class="py-3">Break Time</th>
                        <th class="py-3">Duration Per Section</th>
                        <th class="py-3">Note</th>
                        <th class="py-3">Address</th>
                        <th></th><th></th>
                    </tr>
                </thead>
                <tbody>

                @foreach ($employees as $item)

                    <tr>
                        <td class="py-3">{{$loop->iteration}}</td>
                        <td class=" py-3"><img src="{{ asset($item->profile) }}" alt="Profile" style="width: 80px; height: 50px; object-fit: cover;"></td>
                        <td class=" py-3">{{$item->employee_name}}</td>
                        <td class=" py-3">{{$item->position}}</td>
                        <td class=" py-3">{{$item->email}}</td>
                        <td class=" py-3">{{$item->phone}}</td>
                        <td class=" py-3">{{$item->breaktime}}</td>
                        <td class=" py-3">{{$item->duration}}</td>
                        <td class=" py-3">{{$item->note}}</td>
                        <td class=" py-3">{{$item->address}}</td>
                        <td class=" py-3" style="width: 50px;"><a href="{{route('admin.employee.edit',$item->employee_id)}}"><i class="fa-solid fa-pen-to-square"></i></a></td>
                        <td class=" py-3"><a href="{{route('admin.employee.delete',$item->user_id)}}"><i class="fa-solid fa-trash text-danger"></i></a></td>
                    </tr>

                @endforeach
            </tbody>
            </table>
        </div>
    </div>
    <script>
        document.addEventListener('click', function(e) {

            if (e.target.classList.contains('add-slot')) {

                let day = e.target.dataset.day;
                let container = document.querySelector('.slot-container[data-day="' + day + '"]');

                let index = container.querySelectorAll('.slot-row').length;

                let row = `
            <div class="row mb-2 slot-row">
                <div class="col-md-5">
                    <input type="time"
                        name="days[${day}][${index}][start]"
                        class="form-control"
                        required>
                </div>

                <div class="col-md-5">
                    <input type="time"
                        name="days[${day}][${index}][end]"
                        class="form-control"
                        required>
                </div>

                <div class="col-md-2">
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

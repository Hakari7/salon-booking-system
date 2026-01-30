@extends(Auth::user()->role === 'superadmin' ? 'admin.master' : 'admin.adminmaster')


@section('content')
    <div class="container-lg" style="margin-top: 100px;height:100vh;">
        <div>
            <form
                action="{{ auth()->user()->role === 'superadmin'
                    ? route('superadmin.booking.bookinglist')
                    : route('admin.booking.bookinglist') }}"
                method="GET">

                <div class="input-group w-25 mb-3">
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                        placeholder="Enter Name or Date...">

                    <button type="submit" class="btn bg-dark text-white">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </button>
                </div>
            </form>

            <div class="py-3">

                <a href="{{ route('superadmin.booking.bookinglist', ['status' => 'pending']) }}"
                    class="btn me-2 {{ request('status', 'pending') == 'pending' ? 'btn-primary' : 'btn-outline-primary' }}">
                    Pending
                </a>

                <a href="{{ route('superadmin.booking.bookinglist', ['status' => 'all']) }}"
                    class="btn {{ request('status') == 'all' ? 'btn-primary' : 'btn-outline-primary' }}">
                    All
                </a>

            </div>

            <div class="table-responsive">
                <table class="table table-hover shadow-sm ">
                    <thead class="bg-primary text-white">
                        <tr class="table-danger">
                            <th>No.</th>
                            <th>Sevice Name</th>
                            <th>Username</th>
                            <th>Employee's Name</th>
                            <th>Booking Time</th>
                            <th>Date</th>
                            <th>Amount</th>
                            <th></th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($bookings as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td><a
                                        href="{{ route('superadmin.booking.bookingcheck', $item->booking_id) }}">{{ $item->service_name }}</a>
                                </td>
                                <td>{{ $item->name }}</td>
                                <td>{{ $item->employee_name ?? 'Not Assigned' }}</td>
                                <td>{{ $item->time }}</td>
                                <td>{{ $item->booking_date }}</td>
                                <td>{{ $item->amount }} ks</td>
                                <td><a
                                        href="{{ route('superadmin.booking.bookingcheck', $item->booking_id) }}">{{ $item->status }}</a>
                                </td>
                                @if ($item->status == 'canceled' || $item->status == 'rejected')
                                    <td><a href="{{ route('admin.booking.bookingdelete', $item->booking_id) }}"><i
                                                class="fa-solid fa-trash btn-danger text-danger"></i></a></td>
                                @endif

                            </tr>
                        @endforeach



                    </tbody>
                </table>

            </div>

        </div>
    </div>
    @if(session('success'))
    <script>
        alert("{{ session('success') }}");
    </script>

    @endif
@endsection

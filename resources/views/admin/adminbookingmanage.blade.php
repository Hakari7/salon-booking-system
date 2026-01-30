@extends(Auth::user()->role === 'superadmin' ? 'admin.master' : 'admin.adminmaster')


@section('content')
    <div class="container-lg" style="margin-top: 100px;height:100vh;">
        <div>
            <form action="{{ auth()->user()->role === 'superadmin'
        ? route('superadmin.booking.bookinglist')
        : route('admin.booking.bookinglist') }}"
      method="GET">

    <div class="input-group w-25 mb-3">
        <input type="text" name="search"
               value="{{ request('search') }}"
               class="form-control"
               placeholder="Enter Name or Date...">

        <button type="submit" class="btn bg-dark text-white">
            <i class="fa-solid fa-magnifying-glass"></i>
        </button>
    </div>
</form>


    <div class="table-responsive">
        <table class="table table-hover shadow-sm ">
                <thead class="bg-primary text-white">
                    <tr class="table-danger">
                        <th>ID</th>
                        <th>Sevice Name</th>
                        <th>Username</th>
                        <th>Employee's Name</th>
                        <th>Booking Time</th>
                        <th>Date</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($bookings as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><a href="{{route('admin.booking.bookingcheck',$item->booking_id)}}">{{$item->service_name}}</a></td>
                            <td>{{ $item->name }}</td>
                            <td>{{ $item->employee_name ?? 'Not Assigned' }}</td>
                            <td>{{ $item->time }}</td>
                            <td>{{ $item->booking_date }}</td>
                            <td>{{$item->status}}</td>


                        </tr>
                    @endforeach



                </tbody>
            </table>

    </div>

        </div>
    </div>
@endsection

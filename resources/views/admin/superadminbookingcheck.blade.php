@extends(Auth::user()->role === 'superadmin' ? 'admin.master' : 'admin.adminmaster')

@section('content')
    <div class="container-lg">
        <div class="card  my-5 mx-5">
            <form action="{{route('superadmin.booking.bookingupdate')}}" method="post" enctype="multipart/form-data">
                @csrf

                <div class="card-body">
                    <input type="hidden" name="booking_id" value="{{ $bookings->booking_id }}">

                    <div class="mb-3">
                        <label class="form-label">Service Name</label>
                        <select class="form-control" style="background-color: var(--primary-color);" name="service" id="">
                            @foreach ($services as $item)
                                <option {{$bookings->service_id== $item->service_id? 'selected' : ''}} value="{{$item->service_id}}">{{$item->service_name}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">User Name</label>
                        <input type="text" class="form-control" name="name" id=""  disabled
                            value="{{ $bookings->name }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Employee's Name</label>
                        <input type="text" class="form-control" name="employee_name" id=""  disabled
                            value="{{ $bookings->employee_name }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Booking Time</label>
                        <input type="text" class="form-control" name="name" id=""  disabled
                            value="{{ $bookings->time }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Date</label>
                        <input type="text" class="form-control" name="name" id=""  disabled
                            value="{{ $bookings->booking_date }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Amount</label>
                        <input type="text" class="form-control" name="name" id=""  disabled
                            value="{{ $bookings->amount }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-control" style="background-color: var(--primary-color)" name="status" id="">
                            <option @if ($bookings->status == 'pending') selected @endif value="pending">Pending</option>
                            <option @if ($bookings->status == 'confirmed') selected @endif value="confirmed">Confirmed</option>
                            <option @if ($bookings->status == 'rejected') selected @endif value="rejected">Rejected</option>
                            <option @if ($bookings->status == 'canceled') selected @endif value="canceled">Canceled</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Status Information</label>
                        <textarea class="form-control" placeholder="Why this status is chosen?" name="status_note" id="" cols="30" rows="10"></textarea>
                    </div>

                    <button type="submit" class="btn" style="background-color: var(--primary-color)">Save</button>


                </div>
        </div>
    @endsection

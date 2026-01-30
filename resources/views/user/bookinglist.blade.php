@extends('user.master')

@section('content')
    <div class="container " style="margin-top: 100px">
        <div class="table-responsive">
            <table class="table table-hover shadow-sm ">
                <thead class="bg-primary text-white">
                    <tr class="table-danger">
                        <th>No.</th>
                        <th>Sevice Name</th>
                        <th>Employee name</th>
                        <th>Booking Time</th>
                        <th>Date</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($bookings as $item)
                        <tr>
                            <td>{{$loop->iteration}}</td>
                            <td>{{ $item->service_name }}</td>
                            <td>{{ $item->employee_name }}</td>
                            <td>{{ $item->time }}</td>
                            <td>{{ $item->booking_date }}</td>
                            <td>{{ $item->amount }} ks</td>
                            <td>{{ $item->status }}</td>
                            <td>

                                @php
                                    $timeParts = explode('-', $item->time);
                                    $startTime = trim($timeParts[0]);
                                    $appointment = \Carbon\Carbon::parse($item->booking_date . ' ' . $startTime);
                                    $canCancel = $appointment->diffInHours(now(), false) < -24;
                                @endphp

                                @if ($item->status == 'confirmed' && $canCancel)
                                    <form action="{{ route('user.appointmentcancel', $item->booking_id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-danger">Cancel Booking</button>
                                    </form>
                                @elseif ($item->status == 'pending' && $canCancel)
                                    <form action="{{ route('user.appointmentcancel', $item->booking_id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-danger">Cancel Booking</button>
                                    </form>
                                @elseif(!$canCancel && $item->status == 'confirmed')
                                    <span class="text-muted" title="Too late to cancel online">Can't Cancel</span>
                                @endif

                            </td>

                        </tr>
                    @endforeach


                </tbody>
            </table>
        </div>
    </div>
@endsection

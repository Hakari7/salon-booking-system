@extends(Auth::user()->role === 'superadmin' ? 'admin.master' : 'admin.adminmaster')

@section('content')
    <div>
        <h3 class="mt-5 mb-5" style="color: var(--primary-color);">Booking Status Report</h3>
        <div class="mb-3 d-flex flex-wrap align-items-center gap-2">

            <!-- Quick Filter Buttons -->
            <div class="btn-group col-6 me-5">

                <a href="{{ request()->fullUrlWithQuery(['filter' => 'daily']) }}"
                    class="btn btn-sm {{ request('filter', 'daily') == 'daily' ? 'btn-primary' : 'btn-outline-primary' }}">Daily</a>
                <a href="{{ request()->fullUrlWithQuery(['filter' => 'weekly']) }}"
                    class="btn btn-sm {{ request('filter') == 'weekly' ? 'btn-primary' : 'btn-outline-primary' }}">Weekly</a>
                <a href="{{ request()->fullUrlWithQuery(['filter' => 'monthly']) }}"
                    class="btn btn-sm {{ request('filter') == 'monthly' ? 'btn-primary' : 'btn-outline-primary' }}">Monthly</a>



            </div>

            <div>
                <!-- Custom Date Range -->
                <form method="GET" class="d-flex  gap-1 ">
                    <input type="date" name="start" value="{{ request('start') }}"
                        class="form-control form-control-sm">
                    <input type="date" name="end" value="{{ request('end') }}" class="form-control form-control-sm">
                    <button class="btn btn-sm text-white" style="background-color:var(--primary-color); ">Filter</button>
                </form>
            </div>

        </div>

        <!-- Show Active Filter -->
        @if ($start && $end)
            <p class="mb-2 mt-4">Showing data from <strong>{{ $start->format('d M Y') }}</strong> to
                <strong>{{ $end->format('d M Y') }}</strong>
            </p>
        @endif


        <div class="table-responsive mb-5">
            <table class="table">
                <thead>
                    <tr class="table-danger table-striped">
                        <th class="py-3">No.</th>
                        <th class="py-3">Employee</th>
                        <th class="py-3">Confirmed</th>
                        <th class="py-3">Cancelled</th>
                        <th class="py-3">Rejected</th>
                        <th class="py-3">Total Bookings</th>
                    </tr>
                </thead>
                <tbody>

                    @forelse ($rows as $row)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $row->employee->employee_name ?? 'N/A' }}</td>
                            <td>{{ $row->confirmed }}</td>
                            <td>{{ $row->cancelled }}</td>
                            <td>{{ $row->rejected }}</td>
                            <td>{{$row->total}}</td>
                        </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted">No data available</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endsection

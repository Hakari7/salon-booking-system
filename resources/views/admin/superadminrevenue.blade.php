@extends(Auth::user()->role === 'superadmin' ? 'admin.master' : 'admin.adminmaster')

@section('content')
    <div>
        <h3 class="mt-5 mb-5" style="color: var(--primary-color);">Revenue By Staff Report</h3>
        <div class="mb-3 d-flex flex-wrap align-items-center gap-2">

            <div class="btn-group col-6 me-5">

                    <a href="{{ request()->fullUrlWithQuery(['filter' => 'daily']) }}"
                    class="btn btn-sm {{ request('filter', 'daily') == 'daily' ? 'btn-primary' : 'btn-outline-primary' }}">Daily</a>
                <a href="{{ request()->fullUrlWithQuery(['filter' => 'weekly']) }}"
                    class="btn btn-sm {{ request('filter') == 'weekly' ? 'btn-primary' : 'btn-outline-primary' }}">Weekly</a>
                <a href="{{ request()->fullUrlWithQuery(['filter' => 'monthly']) }}"
                    class="btn btn-sm {{ request('filter') == 'monthly' ? 'btn-primary' : 'btn-outline-primary' }}">Monthly</a>


            </div>

            <div>

            <form method="GET" class="d-flex  gap-1 ">
                <input type="date" name="start" value="{{ request('start') }}" class="form-control form-control-sm">
                <input type="date" name="end" value="{{ request('end') }}" class="form-control form-control-sm">
                <button class="btn btn-sm text-white" style="background-color:var(--primary-color); ">Filter</button>
            </form>
        </div>

        </div>

        <div class="mt-5 mb-3">

    @if($start && $end)
    <p>From <strong>{{ $start->format('d M Y') }}</strong> to <strong>{{ $end->format('d M Y') }}</strong></p>
    @endif
</div>

<table class="table table-striped ">
    <thead>
        <tr class="table-danger table-striped">
            <th class="py-3">No.</th>
            <th class="py-3">Employee</th>
            <th class="py-3">Total Bookings</th>
            <th class="py-3">Total Revenue</th>
        </tr>
    </thead>
    <tbody>
        @forelse($employees as $emp)
        <tr>
            <td>{{$loop->iteration}}</td>
            <td>{{ $emp->employee->employee_name ?? 'N/A' }}</td>
            <td>{{ $emp->total_bookings }}</td>
            <td>{{ $emp->total_revenue}} ks</td>
        </tr>
        @empty
        <tr>
            <td colspan="3" class="text-center text-muted">No data available</td>
        </tr>
        @endforelse
    </tbody>
</table>

@endsection

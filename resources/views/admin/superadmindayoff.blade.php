@extends(Auth::user()->role === 'superadmin' ? 'admin.master' : 'admin.adminmaster')

@section('content')
    <div>
        <h3 class="mt-5 mb-5" style="color: var(--primary-color);">Staff Day Off Report</h3>
        <div class="mb-3 d-flex flex-wrap align-items-center gap-2">


            <div>

            <form method="GET" class="d-flex  gap-1 ">
                <input type="date" name="start" value="{{ request('start') }}" class="form-control form-control-sm">
                <input type="date" name="end" value="{{ request('end') }}" class="form-control form-control-sm">
                <button class="btn btn-sm text-white" style="background-color:var(--primary-color); ">Filter</button>
            </form>
        </div>

        </div>

        <div class="mt-5 mb-3">

    <div class="mt-5 mb-3">
    @if(isset($year))
    <p>Showing data for the year <strong>{{ $year }}</strong></p>
    @endif
</div>

</div>

<table class="table table-hover table-striped">
    <thead>
        <tr class="table-danger">
            <th class="py-3">No.</th>
            <th class="py-3">Employee</th>
            <th class="py-3">Position</th>
            <th class="py-3">Total Day Off</th>
        </tr>
    </thead>
    <tbody>
        @forelse($employees as $emp)
        <tr>
            <th>{{$loop->iteration}}</th>
            <td>{{ $emp->employee_name }}</td>
            <td>{{ $emp->position }}</td>
            <td>{{ $emp->dayoff_total }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="3" class="text-center text-muted">No data available</td>
        </tr>
        @endforelse
    </tbody>
</table>


@endsection

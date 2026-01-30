@extends(Auth::user()->role === 'superadmin' ? 'admin.master' : 'admin.adminmaster')

@section('content')
<div class="container mt-4">

    <h3 class="mb-4" style="color:var(--primary-color)">Dashboard</h3>

    <div class="row g-4 mt-4">

        {{-- Total Bookings --}}
        <div class="col-md-3">
            <div class="card shadow-lg border-0">
                <div class="card-body rounded" style="background-color: var(--primary-color);">
                    <h6 class="text-muted">Total Bookings</h6>
                    <h3 class="text-white">{{ $totalBookings }}</h3>
                </div>
            </div>
        </div>

        {{-- Revenue --}}
        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body rounded" style="background-color: var(--primary-color);">
                    <h6 class="text-muted">Revenue</h6>
                    <h3 class="text-white">{{ number_format($totalRevenue) }} Ks</h3>
                </div>
            </div>
        </div>

        {{-- Employees --}}
        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body rounded" style="background-color: var(--primary-color);">
                    <h6 class="text-muted">Employees</h6>
                    <h3 class="text-white">{{ $totalEmployees }}</h3>
                </div>
            </div>
        </div>

        {{-- Popular Service --}}
        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body rounded" style="background-color: var(--primary-color);">
                    <h6 class="text-muted">Popular Service</h6>
                    <h4 class="text-white">{{ $popularService->service_name ?? '-' }}</h4>
                </div>
            </div>
        </div>

    </div>

    {{-- Status , Top Employee --}}
    <div class="row mt-5">

        <div class="col-md-6 col-sm-12 ">
            <div class="card shadow-lg mt-2" style="height: 200px;">
                <div class="card-header" style="background-color: var(--primary-color);">Bookings Status</div>
                <div class="card-body pb-4">
                    @foreach($bookingStatus as $row)
                        <p class="mb-1">
                            {{ ucfirst($row->status) }} :
                            <strong>{{ $row->total }}</strong>
                        </p>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="col-md-4 offset-md-2 col-sm-12 ">
            <div class="card shadow-lg ps-4 mt-2"  style="background-color: var(--primary-color);">
                <div class="my-4 text-muted">Top Employee</div>
                <div class="card-body text-white">
                    <h5>{{ $topEmployee->employee_name ?? '-' }}</h5>
                    <p>Total Bookings: {{ $topEmployee->total ?? 0 }}</p>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection

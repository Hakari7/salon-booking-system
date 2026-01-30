<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    {{-- Bootstrap Css --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    {{-- Custom Css --}}
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    {{-- Google Font --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap"
        rel="stylesheet">
    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    {{-- Sweet Alert --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    {{-- FullCalendar CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css" rel="stylesheet">


</head>

<body>
    <nav class="navbar navbar-expand-sm navbar-dark shadow-sm" style="background-color:var(--primary-color);">
        <div class="container-fluid">
            <img src="" style="width: 100px;" alt="">


            <ul class="nav justify-content-end pe-5">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle pe-5" href="#" role="button"
                        data-bs-toggle="dropdown">{{ Auth::user()->name }}</a>
                    <ul class="dropdown-menu">
                        <li>
                            <a class="dropdown-item"
                                href="{{ Auth::user()->role === 'superadmin'
                                    ? route('superadmin.changeProfile.edit')
                                    : route('admin.changeProfile.edit') }}">
                                Change Profile
                            </a>
                        </li>
                        @if (Auth::user()->role == 'superadmin')
                            <li><a class="dropdown-item" href="{{ route('admin.employee.employeelist') }}">Add
                                    Employee</a></li>
                        @endif

                        <li>
                            <a class="dropdown-item"
                                href="{{ Auth::user()->role === 'superadmin'
                                    ? route('superadmin.changeProfile.password')
                                    : route('admin.changeProfile.password') }}">
                                Change Password
                            </a>
                        </li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="btn btn-link">
                                    Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </nav>
    <section class="container-fluid">

        <div class="row">
            <div class="pt-4 col-sm-12 col-md-2 d-flex justify-content-start align-content-start p-0"
                style="height: auto;background-color: var(--primary-color);">
                <div class=" w-100 p-0">
                    <ul class="list-unstyled p-0 m-0 w-100 sidebar-menu">

                        <li class="d-flex justify-content-center w-100">
                            <img src="{{ asset('img/nailSalonLogo.png') }}" alt="" style="width: 150px;">
                        </li>

                        <li class="mt-5 py-3 w-100 sidebar-item {{ Route::is('superadmin.dashboard') ? 'active' : '' }}">
                            <a class="text-decoration-none text-white d-block w-100 ps-3"
                                href="{{ route('superadmin.dashboard') }}"><i class="fa-solid fa-grip"></i>
                                Dashboard
                            </a>
                        </li>

                        <li
                            class=" py-3 w-100">
                            <div class="dropdown show">
                                <a class="btn text-start dropdown-toggle text-decoration-none text-white d-block w-100 ps-3"
                                    href="#" role="button" id="dropdownMenuLink" data-bs-toggle="dropdown"
                                    aria-expanded="false"><i class="fa-solid fa-chart-line"></i>
                                    Reports
                                </a>
                                <div class="dropdown-menu" aria-labelledby="dropdownMenuLink">
                                    <a class="dropdown-item" href="{{route('admin.bookingreport')}}">Bookings Report</a>
                                    <a class="dropdown-item" href="{{route('admin.revenue')}}">Total Revenue</a>
                                    <a class="dropdown-item" href="{{route('admin.servicereport')}}">Services Report</a>
                                    <a class="dropdown-item" href="{{route('admin.dayoffreport')}}">Employee Total Day Off</a>
                                </div>
                            </div>
                        </li>

                        <li class="py-3 w-100 sidebar-item {{ Route::is('superadmin.timetable') ? 'active' : '' }}">
                            <a class="text-decoration-none text-white d-block w-100 ps-3"
                                href="{{ route('superadmin.timetable') }}"><i class="fa-solid fa-table"></i>
                                Timetables
                            </a>
                        </li>

                        <li class="py-3 w-100 sidebar-item {{ Route::is('admin.booking') ? 'active' : '' }}">
                            <a class="d-block w-100 ps-3 text-decoration-none text-white"
                                href="{{ route('admin.booking') }}"><i class="fa-solid fa-circle-plus"></i>
                                Create Booking
                            </a>
                        </li>

                        <li class="py-3 w-100 sidebar-item {{ Route::is('superadmin.booking.*') ? 'active' : '' }}">
                            <a class="d-block w-100 ps-3 text-decoration-none text-white"
                                href="{{ route('superadmin.booking.bookinglist') }}"><i class="fa-solid fa-list"></i>
                                Bookings List
                            </a>
                        </li>

                        <li class="py-3 w-100 sidebar-item {{ Route::is('admin.category.*') ? 'active' : '' }}">
                            <a class="d-block w-100 ps-3 text-decoration-none text-white"
                                href="{{ route('admin.category.services') }}"><i class="fa-solid fa-list"></i>
                                Categories List
                            </a>
                        </li>

                        <li class="py-3 w-100 sidebar-item {{ Route::is('admin.service*') ? 'active' : '' }}">
                            <a class="d-block w-100 ps-3 text-decoration-none text-white sidebar-link"
                                href="{{ route('admin.service') }}"><i class="fa-solid fa-circle-plus"></i>
                                Create Services
                            </a>
                        </li>

                        {{-- <li class="py-3 w-100 sidebar-item {{ Route::is('superadmin.customer.*') ? 'active' : '' }}">
                            <a class="d-block w-100 ps-3 text-decoration-none text-white"
                                href="{{ route('superadmin.customer.customerlist') }}">
                                Customer List
                            </a>
                        </li> --}}

                        <li
                            class="py-3 w-100 sidebar-item {{ Route::is('admin.employee.employeelist') ? 'active' : '' }}">
                            <a class="d-block w-100 ps-3 text-decoration-none text-white"
                                href="{{ route('admin.employee.employeelist') }}"><i class="fa-solid fa-list"></i>
                                Employee List
                            </a>
                        </li>

                        <li class="py-3 w-100 sidebar-item {{ Route::is('admin.employee.dayoff') ? 'active' : '' }}">
                            <a class="d-block w-100 ps-3 text-decoration-none text-white"
                                href="{{ route('admin.employee.dayoff') }}"><i class="fa-solid fa-calendar-days"></i>
                                Days Off
                            </a>
                        </li>

                        <li class="py-3 w-100 sidebar-item {{ Route::is('admin.contact.*') ? 'active' : '' }}">
                            <a class="d-block w-100 ps-3 text-decoration-none text-white"
                                href="{{ route('admin.contact.contactlist') }}"><i class="fa-solid fa-id-badge"></i>
                                Contact
                            </a>
                        </li>

                    </ul>

                </div>
            </div>

            <div class="col-sm-12 col-md-10" style="height: auto;background-color:var(--secondary-color);">
                @yield('content')
            </div>
        </div>
    </section>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>


</body>

</html>

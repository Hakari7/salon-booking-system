<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    {{-- Bootstrap Css --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    {{-- Custom Css --}}
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    {{-- Google Font --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap" rel="stylesheet">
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
          <a class="nav-link dropdown-toggle pe-5" href="#" role="button" data-bs-toggle="dropdown">{{Auth::user()->name}}</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="{{route('admin.changeProfile.edit')}}">Change Profile</a></li>
             <li><a class="dropdown-item" href="{{route('admin.changeProfile.password')}}">Change Password</a></li>
            <li><form method="POST" action="{{ route('logout') }}">
    @csrf
    <button type="submit" class="btn btn-link">
        Logout
    </button>
</form></li>
          </ul>
        </li>
      </ul>
    </div>
</nav>
    <section class="container-fluid">

        <div class="row">
        <div class="pt-4 col-sm-12 col-md-2 d-flex justify-content-start align-content-start p-0" style="height: auto;background-color: var(--primary-color);">
            <div class=" w-100 p-0">
                <ul class="list-unstyled p-0 m-0 w-100 sidebar-menu">
                    <li class="d-flex justify-content-center w-100"><img src="{{asset('img/nailSalonLogo.png')}}" alt="" style="width: 150px;"></li>
                    <li class=" py-3 mt-5 w-100 sidebar-item {{ Route::is('admin.admindashboard') ? 'active' : '' }}"><a class="text-decoration-none text-white d-block w-100 ps-3" href="{{route('admin.admindashboard')}}"><i class="fa-solid fa-table"></i> Timetable</a></li>
                    <li class="py-3 w-100 sidebar-item {{ Route::is('admin.booking.bookinglist') ? 'active' : '' }}"><a class="d-block w-100 ps-3 text-decoration-none text-white" href="{{route('admin.booking.bookinglist')}}"><i class="fa-solid fa-list"></i> Bookings</a></li>
                </ul>
            </div>
        </div>

        <div class="col-sm-12 col-md-10"  style="height: auto;background-color:var(--secondary-color);">
            @yield('content')
        </div>
    </div>
    </section>

{{-- Bootstrap JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>


</body>
</html>

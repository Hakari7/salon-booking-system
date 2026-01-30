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

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Abril+Fatface&display=swap" rel="stylesheet">
    {{-- Font Awesome --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
</head>

<body>

    <section id="Homenavbar">

        <nav class="navbar navbar-expand-md navbar-light" style="background-color: var(--primary-color);">
            <div class="container-fluid">
                <a class="navbar-brand w-25 ps-4 mb-1 " href="#"><img src="{{ asset('img/nailSalonLogo.png') }}"
                        alt="" style="width: 110px; height:45px;"></a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#collapsibleNavbar">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="collapsibleNavbar">
                    <ul class="navbar-nav">
                        <li class="nav-item pe-lg-5">
                            <a class="nav-link" href="{{ url('/home') }}">Home</a>
                        </li>
                        <li class="nav-item pe-lg-5">
                            <a class="nav-link" href="{{ url('/about') }}">About</a>
                        </li>
                        <li class="nav-item pe-lg-5">
                            <a class="nav-link" href="{{ route('user.servicelist') }}">Services</a>
                        </li>
                        <li class="nav-item pe-lg-5">
                            <a class="nav-link" href="{{ url('/location') }}">Location</a>
                        </li>
                        <li class="nav-item pe-lg-5">
                            <a class="nav-link"
                                href="{{ Auth::check() ? url('/contact') : url('/userlogin') }}">Contact</a>
                        </li>
                        <li class="nav-item pe-lg-5">
                            <a class="nav-link" href="{{ url('/faqs') }}">FAQs</a>
                        </li>
                        <li class="nav-item">
                            <button
                                style="border-radius: 10px;border: 0px solid var(--secondary-color); box-shadow: 0px 0px 8px var(--secondary-color);"><a
                                    class="nav-link"
                                    href="{{ Auth::check() ? route('user.booking') : url('/userlogin') }}"
                                    style="border-radius: 10px; color: var(--secondary-color); background-color: var(--other-color);">Booking
                                    Now!</a></button>
                        </li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle pe-5" href="#" role="button"
                                data-bs-toggle="dropdown"><i class="fa-solid fa-circle-user fa-xl"></i></a>
                            <ul class="dropdown-menu">

                                <li><a class="dropdown-item text-dark"
                                        href="{{ Auth::check() ? route('user.appointmentlist') : route('userlogin') }}">Booking List</a></a></li>
                                @if (Auth::check())
                                    {{-- Show Logout if user IS logged in --}}
                                    <li>
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit" class="dropdown-item">Logout</button>
                                        </form>
                                    </li>
                                @else
                                    {{-- Show Login and Register if user IS NOT logged in --}}
                                    <li>
                                        <a class="dropdown-item text-dark" href="{{ url('/userlogin') }}">Login</a>
                                    </li>
                                @endif

                            </ul>
                        </li>
                    </ul>



                </div>
            </div>
        </nav>
    </section>

    @yield('content')


    <div class="container-fluid" style="background-color: var(--primary-color);margin-top:200px;">
        <div class="offset-1">
            <div class="row text-white" style="height: auto;">
                <div class="col-lg-3 col-sm-6 pt-4">
                    <div class="row">
                        <div class="col-1" style="color: var(--secondary);">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>
                        <div class="col-11">
                            <h6>Address</h6>
                            <p style="width: 170px; font-size: 14px;"> A108 Adam Street New York, NY 535022 </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 pt-4">
                    <div class="row ">
                        <div class="col-1" style="color: var(--secondary);">
                            <i class="fa-solid fa-phone"></i>
                        </div>
                        <div class="col-11">
                            <h6>Contact</h6>
                            <p style="width: 190px; font-size: 14px;"> Phone: +1 5589 55488 55 Email: info@example.com
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 pt-4">
                    <div class="row ">
                        <div class="col-1" style="color: var(--secondary);">
                            <i class="fa-solid fa-clock"></i>
                        </div>
                        <div class="col-11">
                            <h6>Opening Hours</h6>
                            <p style="width: 170px; font-size: 14px;"> Mon-Sun: 8AM - 5PM </p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 pt-4">
                    <div class="row ">
                        <div class="col-1" style="color: var(--secondary);">
                        </div>
                        <div class="col-11 mb-5">
                            <h6>Follow Us</h6>
                            <div class="pt-3">
                    <a href="" style="color: var(--secondary-color);"><i class="fa-brands fa-facebook me-2"></i></a>
                    <a href="" style="color: var(--secondary-color);"><i class="fa-brands fa-instagram me-2"></i></a>
                    <a href="" style="color: var(--secondary-color);"><i class="fa-brands fa-x-twitter me-2"></i></a>
                </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
    {{-- jQuery (required by the custom carousel script) --}}
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>



</body>

</html>

@extends('user.master')

@section('content')

{{-- Front First Page --}}
<section>
    <div class="position-relative" style="height:100vh; overflow:hidden;">
        <img src="img/salon.jpg" alt="Salon background" style="width:100%; height:100%; object-fit:cover;">

        <div style="position:absolute; inset:0; background:rgba(0,0,0,0.45); display:flex; align-items:center; justify-content:center; text-align:center; padding:1rem;">
            <div>
                <img class=" mb-3" src="img/nailSalonLogo.png" alt="Logo" style="max-width:140px;">

                <h1 style="color:#fff; font-size:clamp(2rem,6vw,4.5rem); font-family: 'Abril Fatface', serif; font-weight: 100px; font-style: normal; letter-spacing:0.06em; margin:0; text-shadow:0 6px 18px rgba(0,0,0,0.6);">Classy and Fabulous</h1>

                <p style="color:#fff; opacity:0.95; font-size:clamp(1rem,2.2vw,1.25rem); margin-top:0.5rem;">The best professional nail care — book your appointment today</p>

                <a href="{{ Auth::check() ? route('user.booking') : route('userlogin') }}" class="btn btn-light btn-lg mt-3" style="font-weight:600; background-color: var(--primary-color); color: var(--secondary-color); box-shadow: 0px 0px 8px var(--secondary-color);">Book Now</a>
            </div>
        </div>
    </div>
</section>

{{-- Intro --}}
<section class="container-lg pt-5" style="height:auto">
    <div class="row mb-5">
        <div class="col-lg-6 col-sm-12">
            <h2 style="font-family: 'Abril Fatface', serif; font-weight: 100; font-style: normal; color: var(--other-color);">Your BFF for all things nails</h2>
            <br>
            <br>
            <p class="fw-bold fs-6">
                Our Bloom Nail Salon has expert nail artists to give you a flawless treatment experience from beginning to end.
            </p>
            <p class="fw-bold fs-6">With style and care advice just for you.</p>
            <br><br>
            <button class="btn border-1 me-2" style="background-color: var(--primary-color); color: var(--secondary-color);"><a href="{{ Auth::check() ? route('user.booking') : route('userlogin') }}" class="text-decoration-none text-white">Book Now!</a></button>
            <button class="btn border-1" style="background-color: var(--secondary-color); color: var(--primary-color); border-color: var(--primary-color);"><a href="{{ Auth::check() ? route('user.contactcreate') : route('userlogin') }}" class="text-decoration-none text-dark">Contact</a></button>
        </div>
        <div class="col-lg-6 col-sm-12">
            <img src="img/nail.png" alt="" style="width: 450px">
        </div>
    </div>
</section>

{{-- Menu --}}

<section class="container-fluid">
    <div class="row">
            <div class="col-md-4 col-sm-12 bg-danger" style="height: 320px; background-image: url('img/best-nail-salons-in-Denver-scaled.jpg'); background-size: cover; background-position: center; height: 100%;">
               <div class="d-flex justify-content-center align-items-end" style="height: 300px;">
                <h2 class="mb-5 ms-5" style="color: var(--other-color);">Booking Info</h2>
                <button class="mb-5 btn" style="margin-left: auto; margin-right: 8px; width: 120px; background-color: var(--other-color); color: var(--secondary-color);"><a href="{{ Auth::check() ? route('user.booking') : route('userlogin') }}" class="text-decoration-none text-white">More</a></button>
               </div>
            </div>
            <div class="col-md-4 col-sm-12 bg-danger" style="height: 320px; background-image: url('img/we-nails.jpg'); background-size: cover; background-position: center; height: 100%;">
               <div class="d-flex justify-content-center align-items-end" style="height: 300px;">
                <h2 class="mb-5 ms-5" style="color: var(--other-color);">Our Services</h2>
                <button class="mb-5 btn" style="margin-left: auto; margin-right: 8px; width: 120px; background-color: var(--other-color); color: var(--secondary-color);"><a href="{{ route('user.servicelist') }}" class="text-decoration-none text-white">More</a></button>
               </div>
            </div>
             <div class="col-md-4 col-sm-12 bg-danger" style="height: 320px; background-image: url('img/townhouse-beverly-hills-manicure-bar-jn73jwi6-2024-05-22.jpg'); background-size: cover; background-position: center; height: 100%;">
               <div class="d-flex justify-content-center align-items-end" style="height: 300px;">
                <h2 class="mb-5 ms-5" style="color: var(--other-color);">Our Location</h2>
                <button class="mb-5 btn" style="margin-left: auto; margin-right: 8px; width: 120px; background-color: var(--other-color); color: var(--secondary-color);"><a href="{{ route('location') }}" class="text-decoration-none text-white">More</a></button>
               </div>
            </div>
        </div>
        </div>

    </div>
</section>

{{-- Popular Service --}}
<section class="container-fluid pt-5 pb-5" style="background-color: var(--primary-color);">
    <div class="text-center mb-5">
        <h2 style="font-family: 'Abril Fatface', serif; font-weight: 100; font-style: normal; color: var(--secondary-color);">Popular Services</h2>
    </div>
    <div class="row">

        <div class="col-lg-3 col-md-6 pb-2">
            <div class="card" style="height:350px;">
                <a href="{{route('user.servicelist')}}" class="text-decoration-none">
                    <img src="img/we-nails.jpg" style="height:200px;" class="card-img-top" alt="...">
                <div class="card-body">
                    <h5 class="card-title fw-bold" style="color: var(--primary-color);">Signature Pedicure Package</h5>
                    <p class="card-text text-dark fw-bold">For the ultimate pedicure experience, indulge in our Signature Pedicure Package.</p>
                </div>
                </a>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 pb-2">
            <div class="card" style="height:350px;">
                <a href="{{route('user.servicelist')}}" class="text-decoration-none">
                    <img src="img/nail-healthy.jpeg" style="height:200px;" class="card-img-top" alt="...">
                <div class="card-body">
                    <h5 class="card-title fw-bold" style="color: var(--primary-color);">DIAMOND Package</h5>
                    <p class="card-text text-dark fw-bold">Indulge in our Diamond 1 Pedicure Package for a truly lavish experience.</p>
                </div>
                </a>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 pb-2">
            <div class="card" style="height:350px;">
                <a href="{{route('user.servicelist')}}" class="text-decoration-none">
                    <img src="img/nail-service.png" style="height:200px;" class="card-img-top" alt="...">
                <div class="card-body">
                    <h5 class="card-title fw-bold" style="color: var(--primary-color);">Gold Package</h5>
                    <p class="card-text text-dark fw-bold">Step up to our Gold Pedicure Package for a more luxurious experience.</p>
                </div>
                </a>
            </div>
        </div>
        <div class="col-lg-3 col-md-6 pb-2">
            <div class="card" style="height:350px;">
                <a href="{{route('user.servicelist')}}" class="text-decoration-none">
                    <img src="img/professional-manicure-treatment-in-a-beauty-salon-nail-technician-cares-for-client-s-hands-and-fingernails-with-precision-photo.jpg" style="height:200px;" class="card-img-top" alt="...">
                <div class="card-body">
                    <h5 class="card-title fw-bold"  style="color: var(--primary-color);">Silver Pedicure Package</h5>
                    <p class="card-text text-dark fw-bold">Experience a little extra with our Silver Pedicure Package.</p>
                </div>
                </a>
            </div>
        </div>
</section>


{{-- Contact --}}

<section class="container-fluid mt-5 pb-5">

    <div class="text-center mb-5" style="padding-top: 80px">
        <h2 style="font-family: 'Abril Fatface', serif; font-weight: 100; font-style: normal; color: var(--other-color);">Where We Are</h2>
    </div>
    <div class="row">
        <div class="col-6 d-flex justify-content-center align-items-center">
            <img src="img/nailSalonLogo.png" class="w-50" alt="">
        </div>
        <div class="col-6">
            <div>
                <i class="fa-solid fa-location-dot d-inline fa-xl" style="color: var(--other-color)"></i>
                <p class="d-inline ps-3 fw-bold" style="font-size: 18px;">123 Beauty Street, Nail City</p>
            </div>
            <div class="pt-3">
                <i class="fa-solid fa-phone d-inline fa-xl" style="color: var(--other-color)"></i>
                <p class="d-inline ps-3 fw-bold" style="font-size: 18px;">0943432424</p>
            </div>
            <div class="pt-3">
                <i class="fa-solid fa-at d-inline fa-xl" style="color: var(--other-color)"></i>
                <p class="d-inline ps-3 fw-bold" style="font-size: 18px;">bloom@gmail.com</p>
            </div>
                <div class="pt-3 ps-5">
                    <a href="" style="color: var(--primary-color);"><i class="fa-brands fa-facebook me-2"></i></a>
                    <a href="" style="color: var(--primary-color);"><i class="fa-brands fa-instagram me-2"></i></a>
                    <a href="" style="color: var(--primary-color);"><i class="fa-brands fa-x-twitter me-2"></i></a>
                </div>
        </div>
    </div>
</section>

{{-- Gallery--}}
{{-- <section>
     <div class="text-center mt-5">
        <h1 class="gallery" id="gallery">Check <span style="color: var(--secondary);">Our Gallery</span></h1>
     </div>
     <div class="container-lg">
        <div id="carouselExampleControls" class="carousel">
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <div class="card">
                        <div class="img-wrapper"><img src="img/salon.jpg" class="d-block w-100" alt="..."> </div>
                    </div>
                </div>
                <div class="carousel-item">
                    <div class="card">
                        <div class="img-wrapper"><img src="img/salon.jpg" class="d-block w-100" alt="..."> </div>
                    </div>
                </div>
                <div class="carousel-item">
                    <div class="card">
                        <div class="img-wrapper"><img src="img/salon.jpg" class="d-block w-100" alt="..."> </div>
                    </div>
                </div>
                <div class="carousel-item">
                    <div class="card">
                        <div class="img-wrapper"><img src="img/salon.jpg" class="d-block w-100" alt="..."> </div>
                    </div>
                </div>
                <div class="carousel-item">
                    <div class="card">
                        <div class="img-wrapper"><img src="img/salon.jpg" class="d-block w-100" alt="..."> </div>
                    </div>
                </div>
                <div class="carousel-item">
                    <div class="card">
                        <div class="img-wrapper"><img src="img/salon.jpg" class="d-block w-100" alt="..."> </div>
                    </div>
                </div>
                <div class="carousel-item">
                    <div class="card">
                        <div class="img-wrapper"><img src="img/salon.jpg" class="d-block w-100" alt="..."> </div>
                    </div>
                </div>
                <div class="carousel-item">
                    <div class="card">
                        <div class="img-wrapper"><img src="img/salon.jpg" class="d-block w-100" alt="..."> </div>
                    </div>
                </div>
                <div class="carousel-item">
                    <div class="card">
                        <div class="img-wrapper"><img src="img/salon.jpg" class="d-block w-100" alt="..."> </div>
                    </div>
                </div>
                    </div>
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleControls" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
     </div>
</section> --}}

{{-- Home Gallery Carousel Script --}}
{{-- <script>
            var multipleCardCarousel = document.querySelector("#carouselExampleControls");
    if (window.matchMedia("(min-width: 768px)").matches) {
        var carousel = new bootstrap.Carousel(multipleCardCarousel, {
            interval: false,
    });
        var carouselWidth = $(".carousel-inner")[0].scrollWidth;
        var cardWidth = $(".carousel-item").width();
        var scrollPosition = 0;
    $("#carouselExampleControls .carousel-control-next").on("click", function () {
        if (scrollPosition < carouselWidth - cardWidth * 4) {
        scrollPosition += cardWidth;
        $("#carouselExampleControls .carousel-inner").animate(
            { scrollLeft: scrollPosition },
            600
        );
        }
    });
    $("#carouselExampleControls .carousel-control-prev").on("click", function () {
        if (scrollPosition > 0) {
        scrollPosition -= cardWidth;
        $("#carouselExampleControls .carousel-inner").animate(
            { scrollLeft: scrollPosition },
            600
        );
        }
    });
    } else {
    $(multipleCardCarousel).addClass("slide");
    }
</script> --}}

@endsection

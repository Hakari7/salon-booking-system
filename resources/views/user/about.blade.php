@extends('user.master')

@section('content')

<section class="container-lg">
    <h1 class="text-center pt-5" style="font-family: 'Abril Fatface', serif; font-weight: 100; font-style: normal; color: var(--other-color);">About Us</h1>
    <div class="row mt-5 pt-5">
        <div class="col-sm-12 col-md-6 d-flex justify-content-center align-items-center">
            <img src="img/founder.jpg" alt="" style="width:90%; border-radius: 10px;">
        </div>
        <div class="col-sm-12 col-md-6 d-flex align-items-center justify-content-center">
            <div class="w-75 my-2">
                <h2 style="color: var(--other-color);" class=" fw-bold">Our Story</h2>
            <br>
            <p>Our Founder Juanita Huber-Millet launched Townhouse with one goal: to elevate the nail salon experience. </p>
            <p>We’ve thrownx away the rulebook and reinvented it for the modern age, using years of industry research to perfect every aspect from start to finish. Say hello to flawless treatments, beautiful salons, and impeccable service that you can rely on every time.</p>

            </div>
        </div>
    </div>

    <div class="row py-5 mt-5" style="background-color: var(--primary-color);">
        <div class="col-sm-12 col-md-6  d-flex align-items-center justify-content-center">
            <div class="w-75 my-2">
                <h2 style="color: var(--other-color);" class="fw-bold">Bloom Nail Salon</h2>
            <br>
            <p style="color: var(--secondary-color);">At Bloom, we believe your manicure should be nothing short of exceptional. That’s why we proudly offer the industry’s first gel manicure guarantee – because flawless is not just a promise, it’s our standard.</p>
            <p style="color: var(--secondary-color);">If you experience any issues with one of our full gel manicures within seven days of your appointment, we’ll gladly fix it, free of charge. Consider it peace of mind, beautifully polished. While our Express Manicure offers a beautifully efficient option for those on the go, it is not included in the Flawless Finish Guarantee.</p>

            </div>
        </div>
        <div class="col-sm-12 col-md-6  d-flex justify-content-center align-items-center">
            <img src="img/aboutSalon.jpg" alt="" style="width:90%; border-radius: 10px;">
        </div>
    </div>

    <div class="row mt-5 pt-3">
        <div class="col-sm-12 col-md-6  d-flex justify-content-center align-items-center">
            <img src="img/professional-manicure-treatment-in-a-beauty-salon-nail-technician-cares-for-client-s-hands-and-fingernails-with-precision-photo.jpg" alt="" style="width:90%; border-radius: 10px;">
        </div>
        <div class="col-sm-12 col-md-6  d-flex align-items-center justify-content-center">
            <div class="w-75 my-2">
                <h2 style="color: var(--other-color);" class="fw-bold">Nail Experts</h2>
            <br>
            <p>The Bloom team are experts in their field, delivering world-class service all while adhering to industry-leading hygiene standards. Our highly trained nail artists are masters of their craft and will leave you feeling polished to perfection.</p>
            <br>
            <button class="btn fw-bold" style="background-color: var(--primary-color); box-shadow: 0 0px 8px var(--primary-color); color:var(--secondary-color);"><a href="{{ Auth::check() ? route('user.contactcreate') : route('userlogin') }}" class="text-decoration-none text-white">Contact Us!</a></button>
            </div>
        </div>
    </div>

     <div class="row py-5 mt-5" style="background-color: var(--primary-color);">
        <div class="col-sm-12 col-md-6 d-flex align-items-center justify-content-center">
            <div class="w-75 my-2">
                <h2 style="color: var(--other-color);" class="fw-bold">HEALTH & HYGIENE</h2>
                <br>
                <p  style="color: var(--secondary-color);">The health of our customers and hygiene is our utmost priority. That’s why all our tools are either single-use (and recycled) or sterilised in a hospital-grade autoclave machine between each use.</p>
                <p  style="color: var(--secondary-color);">We also believe in ‘better-for-you’ products – all our polishes and gels are at least 3-free so you don’t need to worry about toxic chemicals.</p>
                <br>
                <button class="btn fw-bold" style="background-color: var(--secondary-color); box-shadow: 0 0px 8px var(--secondary-color); color:var(--other-color);"><a href="{{ Auth::check() ? route('user.booking') : route('userlogin') }}" class="text-decoration-none" style="color: var(--primary-color);">Book Now</a></button>
            </div>
        </div>
        <div class="col-sm-12 col-md-6  d-flex justify-content-center align-items-center">
            <img src="img/nail-healthy.jpeg" alt="" style="width:90%; border-radius: 10px;">
        </div>
    </div>

    <div class="row mt-3 py-5">
        <div class="col-sm-12 col-md-6 d-flex justify-content-center align-items-center">
            <img src="img/nail-service.png" alt="" style="width:90%; border-radius: 10px;">
        </div>
        <div class="col-sm-12 col-md-6 d-flex align-items-center justify-content-center">
            <div class="w-75 my-2">
                <h2 style="color: var(--other-color);" class="fw-bold">A LOVE FOR STYLE</h2>
            <br>
            <p>Our specialty is nail art – beautiful looks that are elegant enough to be worn to a meeting, and stylish enough to be worn out to dinner.</p>
            <p>With designs that change from season to season, choose from our Simple & Stylish range or the Elevated & Elegant collection. Got something else in mind? No problem! Our highly trained Nail Artists can work with you to deliver something bespoke and totally unique to you.</p>
            <br>
            <button class="btn fw-bold" style="background-color: var(--primary-color); box-shadow: 0 0px 8px var(--primary-color); color:var(--secondary-color);"><a href="{{ route('user.servicelist') }}" class="text-decoration-none text-white">View Our Services!</a> </button>
            </div>
        </div>
    </div>

</section>



@endsection

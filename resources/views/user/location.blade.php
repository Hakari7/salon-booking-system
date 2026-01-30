@extends('user.master')

@section("content")

<section class="container-lg">
     <div class="text-center my-5">
        <h2 style="font-family: 'Abril Fatface', serif; font-weight: 100; font-style: normal; color: var(--other-color);">Where We Are</h2>
    </div>
    <div class="row pb-5">
        <div class="col-6 d-flex justify-content-center align-items-center">
             <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d30553.417480123047!2d96.08567476272583!3d16.81756384917401!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x30c1eb005b7b7933%3A0x887b1b4e36e12e96!2sNailbox%202!5e0!3m2!1sen!2smm!4v1768453757610!5m2!1sen!2smm" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>
        <div class="col-6 d-flex justify-content-center align-items-center">
            <div class="">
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
    </div>
</section>
@endsection

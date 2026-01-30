@extends('user.master')

@section('content')
    <section class="container-lg">
        <h1 class="text-center py-4">FAQS</h1>
        <div id="accordion">
            <div class="card">
                <div class="card-header" style="background-color: var(--primary-color);">
                    <a class="btn" style="color: var(--secondary-color);" data-bs-toggle="collapse" href="#collapseOne">
                        Where are you located?
                        <i class="fa-regular fa-square-plus"></i>
                    </a>
                </div>
                <div id="collapseOne" class="collapse show" data-bs-parent="#accordion">
                    <div class="card-body">
                        Our full address is:
                        Nail box, Broughton Shopping Park, Chester road, Chester, CH4 0DP
                    </div>
                </div>
            </div>
            <br>
            <div class="card">
                <div class="card-header" style="background-color: var(--primary-color);">
                    <a class="btn" style="color: var(--secondary-color);" data-bs-toggle="collapse" href="#collapseTwo">
                        What are your opening times?
                        <i class="fa-regular fa-square-plus"></i>
                    </a>
                </div>
                <div id="collapseTwo" class="collapse" data-bs-parent="#accordion">
                    <div class="card-body">
                        Mon-Sun: 8AM - 5PM
                    </div>
                </div>
            </div>
            <br>
            <div class="card">
                <div class="card-header" style="background-color: var(--primary-color);">
                    <a class="btn" style="color: var(--secondary-color);" data-bs-toggle="collapse"
                        href="#collapseThree">
                        How do I contact you?
                        <i class="fa-regular fa-square-plus"></i>
                    </a>
                </div>
                <div id="collapseThree" class="collapse" data-bs-parent="#accordion">
                    <div class="card-body">
                        Call us at the salon on 01244 267262 or Email us at hello@nailboxsalon.co.uk
                    </div>
                </div>
            </div>
            <br>
            <div class="card">
                <div class="card-header" style="background-color: var(--primary-color);">
                    <a class="btn" style="color: var(--secondary-color);" data-bs-toggle="collapse"
                        href="#collapseFour">
                        How do I book an appointment?
                        <i class="fa-regular fa-square-plus"></i>
                    </a>
                </div>
                <div id="collapseFour" class="collapse" data-bs-parent="#accordion">
                    <div class="card-body">
                        Select the “Book Now” button floating around at the navbar of your page. Alternatively, give the salon a call on 01244 267262, and we will be happy to book you in over the phone.
                    </div>
                </div>
            </div>
            <br>
            <div class="card">
                <div class="card-header" style="background-color: var(--primary-color);">
                    <a class="btn" style="color: var(--secondary-color);" data-bs-toggle="collapse"
                        href="#collapseFive">
                        Do you accept walk ins?
                        <i class="fa-regular fa-square-plus"></i>
                    </a>
                </div>
                <div id="collapseFive" class="collapse" data-bs-parent="#accordion">
                    <div class="card-body">
                        Yes, we do accept walk ins subject to availability. However, we strongly recommend to book online to secure your appointment in advance.
                    </div>
                </div>
            </div>
            <br>
            <div class="card">
                <div class="card-header" style="background-color: var(--primary-color);">
                    <a class="btn" style="color: var(--secondary-color);" data-bs-toggle="collapse"
                        href="#collapseSix">
                        What is your cancellation policy?
                        <i class="fa-regular fa-square-plus"></i>
                    </a>
                </div>
                <div id="collapseSix" class="collapse" data-bs-parent="#accordion">
                    <div class="card-body">
                        Your appointment is very important to our team at Nailbox. They are reserved especially for you and, while we understand that sometimes schedule adjustments are necessary, we respectfully request at least 24 hours’ notice for cancellations.
                    </div>
                </div>
            </div>
            <br>
        </div>

    </section>
@endsection

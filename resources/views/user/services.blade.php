@extends('user.master')

@section('content')
    <section id="service" class="container-lg">
        <div>
            <h3 class="text-center pt-5">Services</h3>
        </div>
        <div class="d-flex justify-content-center align-items-center my-4">
            <ul class="nav">
                @foreach ($categories as $category)
                    <li class="nav-item me-3">
                        <a class="nav-link px-4 py-2 my-2 rounded-pill
                {{ request('categoryId') == $category->category_id ? 'active' : '' }}"
                            style="background-color: var(--primary-color); color: var(--secondary-color);"
                            href="{{ url('service?categoryId=' . $category->category_id) }}">
                            {{ $category->category_name }}
                        </a>
                    </li>
                @endforeach
            </ul>

        </div>

        <div class="row my-5">

            @foreach ($services as $item)
                <div class=" col-sm-6 col-md-6 col-lg-3 pt-3 d-flex">
                    <div class="card flex-fill">
                        <img class="card-img-top" style="height: 180px; object-fit: cover;"
                            src="{{ asset('img/' . $item->image) }}" alt="Card image">
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title">{{ $item->service_name }}</h5>
                            <p class="card-text flex-grow-1">{{ $item->title }}</p>
                            <a href="{{ route('user.servicedetail', $item->slug) }}" class="btn mt-auto"
                                style="color: var(--secondary-color); background-color: var(--primary-color); border-radius: 19px;">More
                                Details</a>
                        </div>
                    </div>
                </div>
            @endforeach



        </div>





    </section>
@endsection

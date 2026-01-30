@extends('user.master')

@section('content')
    <div class="container-lg">
        <div>
            <a href="{{route('user.servicelist')}}" style="color: var(--primary-color)"><i class="fa-regular fa-circle-left mt-5 fa-xl"></i></a>
        </div>
        <div class="row mt-3">
            <div class="col-6 d-flex justify-content-center align-items-center">
                <img src="{{asset('img/'.$service->image)}}" style="width:75%; height:auto; object-fit:cover; border-radius: 8px;">
            </div>
            <div class="col-6">
                <h2 style="color: var(--primary-color)">{{$service->service_name}}</h2>
                <h4>{{$service->duration}} Min| {{$service->price}} ks</h4>
                <br>
                <p style="line-height: 1.7;"> {{$service->description}}
                </p>

            </div>
        </div>
    </div>
@endsection

@extends('user.master')

@section('content')
    <section class="container-lg">
        <div class="text-center my-5">
            <h2 style="color: var(--other-color)">Contact Us!</h2>
        </div>
        <div class="d-flex justify-content-center mb-5">
            <form action="{{ route('user.contactcreate') }}" method="post"
                style="width:600px; background-color:var(--primary-color); border-radius:10px; box-shadow: 0px 0px 10px var(--primary-color);">
                @csrf
                <div class="px-5 my-5">
                    <label style="color: var(--secondary-color);" for="" class="form-label fs-5 fw-bold">Name</label>
                    <input type="text"
                        class="form-control @error('name')
                    is-invalid
                @enderror"
                        name="name" id="">
                    @error('name')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                    <br><br>
                    <label style="color: var(--secondary-color);" for=""
                        class="form-label fs-5 fw-bold">Email</label>
                    <input type="email"
                        class="form-control @error('email')
                    is-invalid
                @enderror"
                        name="email" id="">
                    @error('email')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                    <br><br>
                    <label style="color: var(--secondary-color);" for=""
                        class="form-label fs-5 fw-bold">Phone</label>
                    <input type="text"
                        class="form-control @error('phone')
                    is-invalid
                @enderror"
                        name="phone" id="">
                    @error('phone')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                    <br><br>
                    <label style="color: var(--secondary-color);" for=""
                        class="form-label fs-5 fw-bold">Subject</label>
                    <input type="text"
                        class="form-control @error('subject')
                    is-invalid
                @enderror"
                        name="subject" id="">
                    @error('subject')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                    <br><br>
                    <label style="color: var(--secondary-color);" for=""
                        class="form-label fs-5 fw-bold">Message</label>
                    <textarea name="message" class="form-control @error('message')
                    is-invalid
                @enderror"
                        id="" cols="30" rows="10">
</textarea>
                    @error('email')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror

                    <button class="btn mt-5"
                        style="background-color:var(--secondary-color); color:var(--primary-color); width:150px; box-shadow:0px 0px 8px var(--secondary-color); font-family: 'Abril Fatface', serif; font-weight: 100px; font-style: normal;">Submit</button>
                </div>


            </form>
        </div>
    </section>
@endsection

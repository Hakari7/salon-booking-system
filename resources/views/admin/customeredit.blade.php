@extends(Auth::user()->role === 'superadmin' ? 'admin.master' : 'admin.adminmaster')

@section('content')
<div style="height: 100vh;">
    <div class="mt-4 pe-4 ms-1 text-end">
        <a href="{{route('admin.customer.customerlist')}}">Back</a>
    </div>
        <h3 class="mb-5 ms-2" style="color: var(--primary-color);">Create Customer Information</h3>
        <div class="card mx-4">
            <form action="{{route('admin.customer.update')}}" method="post" enctype="multipart/form-data">
                @csrf

                <div class="card-body">
                    <div>
                        <input type="text" name="role" value="user" id="" hidden>
                        <input type="text" name="user_id" value="{{$customers->user_id}}" id="" hidden>
                    </div>

                    <div class="row">
                        <div class="col">
                            <div class="mb-3">
                                <label class="form-label">Customer Name</label>
                                <input type="text" name="name" value="{{old('name',$customers->name)}}" class="form-control  @error('name') is-invalid @enderror"
                                    placeholder="Enter Customer Name...">
                                @error('name')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                        <div class="col">
                            <div class="mb-3">
                                <label class="form-label">Customer Email</label>
                                <input type="text" name="email" value="{{old('email',$customers->email)}}" class="form-control  @error('email') is-invalid @enderror"
                                    placeholder="Enter Customer Email...">
                                @error('email')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col">
                            <div class="mb-3">
                                <label class="form-label">Phone Number</label>
                                <input type="number" name="phone" value="{{old('number',$customers->phone)}}" class="form-control "
                                    placeholder="Enter Phone Number">
                                @error('phone')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror

                            </div>
                        </div>
                        <div class="col">
                            <div class="mb-3">
                                <label class="form-label">Address</label>
                                <input type="text" name="address" value="{{old('address',$customers->address)}}" class="form-control "
                                    placeholder="Enter Address">
                                @error('address')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror

                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <input type="submit" value="Edit Customer Information"
                            class=" btn btn-primary w-100 rounded shadow-sm" style="background-color: var(--primary-color);color:var(--secondary-color); border-color:var(--primary-color);">
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

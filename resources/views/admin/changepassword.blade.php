@extends(Auth::user()->role === 'superadmin' ? 'admin.master' : 'admin.adminmaster')

@section('content')
    <div style="height:100vh">
        <h3 class="mb-5 ms-2 mt-4" style="color: var(--primary-color);">Change Profile Information</h3>
        <div class="card mx-4">
            <form action="{{route('admin.changeProfile.changepassword')}}" method="post" enctype="multipart/form-data" class="px-5 py-4">
                @csrf



                            <label class="form-label">Enter Old Password</label>
                            <input type="text" name="oldpsw"
                                class="form-control @error('oldpsw') is-invalid @enderror" placeholder="Old password...">
                            @error('oldpsw')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                            <br>

                            <label class="form-label">Enter New Password</label>
                            <input type="text" name="newpsw"
                                class="form-control @error('newpsw') is-invalid @enderror" placeholder="New Password...">
                            @error('newpsw')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                            <br>

                            <label class="form-label">Confirm Password</label>
                            <input type="text" name="confirmpsw"
                                class="form-control @error('confirmpsw') is-invalid @enderror" placeholder="Confirm Password...">
                            @error('confirmpsw')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                            <br>

                <div class="mb-3">
                    <input type="submit" value="Confirm" class=" btn btn-primary w-100 rounded shadow-sm"
                        style="background-color: var(--primary-color);color:var(--secondary-color); border-color:var(--primary-color);">
                </div>
            </form>
        </div>
    </div>
@endsection

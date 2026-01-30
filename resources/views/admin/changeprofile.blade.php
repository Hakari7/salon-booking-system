@extends(Auth::user()->role === 'superadmin' ? 'admin.master' : 'admin.adminmaster')

@section('content')

<div>
        <h3 class="mb-5 ms-2 mt-4" style="color: var(--primary-color);">Change Profile Information</h3>
        <div class="card mx-4">
            <form action="{{route('admin.changeProfile.update')}}" method="post" enctype="multipart/form-data">
                @csrf

                <div class="card-body">
                    <div class="mb-3">
                        <img class="img-profile mb-3" id="imgPlace" style="width: 250px;"
                         src="{{ Auth::user()->profile ? asset(Auth::user()->profile) : asset('img/profile/default-avatar-profile-picture-male-icon.png') }}" alt="Profile">
                        <br>
                        <input type="file" class="form-control @error('image') is-invalid @enderror"
                            name="image" id="" onchange="loadfile(event)">
                        @error('image')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col">
                            <div class="mb-3">
                                <label class="form-label">Change Name</label>
                                <input type="text" name="name" value="{{old('name',Auth::user()->name)}}" class="form-control @error('name') is-invalid @enderror"
                                    placeholder="Enter Name...">
                                @error('name')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                        <div class="col">
                            <div class="mb-3">
                                <label class="form-label">Change Email</label>
                                <input type="text" name="email" value="{{old('email',Auth::user()->email)}}" class="form-control @error('email') is-invalid @enderror"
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
                                <label class="form-label">Change Phone Number</label>
                                <input type="number" name="phone" value="{{old('phone',Auth::user()->phone)}}" class="form-control @error('phone') is-invalid @enderror"
                                    placeholder="Enter Phone Number">
                                @error('phone')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror

                            </div>
                        </div>
                        <div class="col">
                            <div class="mb-3">
                                <label class="form-label">Change Address</label>
                                <input type="text" name="address" value="{{old('address',Auth::user()->address)}}" class="form-control @error('address') is-invalid @enderror"
                                    placeholder="Enter Address">
                                @error('address')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror

                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <input type="submit" value="Confirm Change"
                            class=" btn btn-primary w-100 rounded shadow-sm" style="background-color: var(--primary-color);color:var(--secondary-color); border-color:var(--primary-color);">
                    </div>
                </div>
            </form>
        </div>
    </div>
    @if (session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                alert("{{ session('success') }}");
            });
        </script>
    @endif

    <script>
        function loadfile(event) {
            var reader = new FileReader();
            reader.onload = function() {
                var data = document.getElementById('imgPlace');
                data.src = reader.result;
            }
            reader.readAsDataURL(event.target.files[0]);
        }

    </script>
@endsection

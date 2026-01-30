@extends(Auth::user()->role === 'superadmin' ? 'admin.master' : 'admin.adminmaster')

@section('content')
    <div>

        <h3 class="mb-5 ms-2 mt-4" style="color: var(--primary-color);">Edit Service</h3>
        <div class="card mx-4">
            <form action="{{ route('admin.service.update') }}" method="post" enctype="multipart/form-data">
                @csrf

                <input type="hidden" name="oldImage" value="{{ $services->image }}">
                <input type="hidden" name="serviceid" value="{{ $services->service_id }}">

                <div class="card-body">
                    <div class="mb-3">
                        <img class="img-profile mb-3" id="imgPlace" style="width: 250px;"
                            src="{{ asset('img/' . $services->image) }}">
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
                                <label class="form-label">Service Name</label>
                                <input type="text" name="name" value="{{ old('name', $services->service_name) }}"
                                    class="form-control @error('name')
                                    is-invalid
                                @enderror"
                                    placeholder="Enter Service Name...">
                                @error('name')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                        <div class="col">
                            <div class="mb-3">
                                <label for="" class="form-label">Category</label>
                                <select name="category" id="" class="form-control">
                                    @foreach ($categories as $item)
                                        <option value="{{ $item->category_id }}"
                                            @if ($item->category_id == $services->category_id) selected @endif>{{ $item->category_name }}
                                        </option>
                                    @endforeach

                                </select>

                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col">
                            <div class="mb-3">
                                <label class="form-label">Price</label>
                                <input type="number" name="price" value="{{ old('price', $services->price) }}"
                                    class="form-control @error('price')
                                is-invalid
                                @enderror "
                                    placeholder="Enter Price">
                                @error('price')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror

                            </div>
                        </div>
                        <div class="col">
                            <div class="mb-3">
                                <label class="form-label">Title</label>
                                <input type="text" name="title" value="{{ old('title', $services->title) }}"
                                    class="form-control @error('title')
                                is-invalid
                                @enderror"
                                    placeholder="Enter Title for Description">
                                @error('title')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror

                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col">
                            <div class="mb-3">
                                <label for="" class="form-label pe-5">Duration</label>
                                <select class="form-control" name="duration" id="">
                                    <option value="30" {{ $services->duration == 30 ? 'selected' : '' }}>30 min
                                    </option>
                                    <option value="45" {{ $services->duration == 45 ? 'selected' : '' }}>45 min
                                    </option>
                                    <option value="60" {{ $services->duration == 60 ? 'selected' : '' }}>60 min
                                    </option>
                                    <option value="75" {{ $services->duration == 75 ? 'selected' : '' }}>1hr 15min
                                    </option>
                                </select>
                            </div>

                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" id="" cols="30" rows="10"
                            class="form-control @error('description')
                            is-invalid
                        @enderror"
                            placeholder="Enter Description...">{{ old('description', $services->description) }}</textarea>
                        @error('description')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <input type="submit" value="Update Service" class="btn btn-primary w-100 rounded shadow-sm"
                            style="background-color: var(--primary-color);color:var(--secondary-color); border-color:var(--primary-color);">

                    </div>
                </div>
            </form>
        </div>
    </div>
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

    @if (session('success'))
<script>
    Swal.fire({
        icon: 'success',
        title: 'Success',
        text: '{{ session('success') }}'
    });
</script>
@endif

@endsection

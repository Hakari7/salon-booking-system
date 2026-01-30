@extends(Auth::user()->role === 'superadmin' ? 'admin.master' : 'admin.adminmaster')

@section('content')
    <div>

        <h3 class="mb-5 ms-2 mt-4" style="color: var(--primary-color);">Create Service</h3>
        <div class="card mx-4">
            <form action="{{ route('admin.service.create') }}" method="post" enctype="multipart/form-data">
                @csrf

                <div class="card-body">
                    <div class="mb-3">
                        <img class="img-profile mb-3" id="imgPlace" style="width: 250px;" src="">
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
                                <input type="text" name="name" value=""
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
                                        <option value="{{ $item->category_id }}">{{ $item->category_name }}</option>
                                    @endforeach

                                </select>

                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col">
                            <div class="mb-3">
                                <label class="form-label">Price</label>
                                <input type="number" name="price" value=""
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
                                <input type="text" name="title" value=""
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
                                    <option value="30">30 min</option>
                                    <option value="45">45 min</option>
                                    <option value="60">60 min</option>
                                    <option value="75">1hr 15min</option>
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
                            placeholder="Enter Description..."></textarea>
                        @error('description')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <input type="submit" value="Create Service" class=" btn btn-primary w-100 rounded shadow-sm"
                            style="background-color: var(--primary-color);color:var(--secondary-color); border-color:var(--primary-color);">
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div>
        <h3 class="mt-5 mb-4" style="color: var(--primary-color);">Service List</h3>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr class="table-danger table-striped">
                        <th class="py-3">No.</th>
                        <th class="py-3">Service Name</th>
                        <th class="py-3">Image</th>
                        <th class="py-3">Category Name</th>
                        <th class="py-3">Price</th>
                        <th class="py-3">Title</th>
                        <th class="py-3">Duration</th>
                        <th class="py-3">Description</th>
                        <th></th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($services as $service)
                        <tr>
                            <td class="py-3">{{ $loop->iteration}}</td>
                            <td class="py-3">{{ $service->service_name }}</td>
                            <td class="py-3">
                                <img src="{{ asset('img/' . $service->image) }}" width="80px" class="img-thumbnail">
                            </td>
                            <td class=" py-3">{{ $service->category_name }}</td>
                            <td class=" py-3">{{ $service->price }}</td>
                            <td class=" py-3">{{ $service->title }}</td>
                            <td class="py-3">{{ $service->duration }}</td>
                            <td class="py-3">{{ $service->description }}</td>
                            <td class=" py-3" style="width: 50px;"><a
                                    href="{{ route('admin.service.edit', $service->service_id) }}"><i
                                        class="fa-solid fa-pen-to-square"></i></a></td>
                            <td class=" py-3"><a onchange="deletefile(event)"
                                    href="{{ route('admin.service.delete', $service->service_id) }}"><i
                                        class="fa-solid fa-trash text-danger"></i></a></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @if (session('success'))
        <script>
            swal("Category Deleted!", "You deleted one category!", "success");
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
    @if(session('success'))
    <script>
        alert("{{ session('success') }}");
    </script>
@endif
@endsection

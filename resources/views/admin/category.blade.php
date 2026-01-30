@extends(Auth::user()->role === 'superadmin' ? 'admin.master' : 'admin.adminmaster')

@section('content')

    <div class="container-fluid" style="height: 100vh;">


        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mt-4 text-gray-800" style="color: var(--primary-color);">Category List</h1>
        </div>

        <div class="">
            <div class="row">
                <div class="col-4">
                    <div class="card">
                        <div class="card-body shadow">
                            <form action="{{ route('admin.category.create') }}" method="post" class="p-3 rounded">
                                @csrf
                                <input type="text" name="categoryName" value="{{ old('categoryName') }}"
                                    class=" form-control @error('categoryName')
                                                is-invalid
                                            @enderror "
                                    placeholder="Category Name...">
                                @error('categoryName')
                                    <small class="text-danger">{{ $message }}</small>
                                    <br>
                                @enderror

                                <input type="submit" id="sweet" value="Create" class="btn mt-3 text-white"
                                    style="background-color:var(--primary-color);">
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col">
                    <table class="table table-hover shadow-sm ">
                        <thead class="table-danger">
                            <tr>
                                <th>No.</th>
                                <th>Name</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>

                            @foreach ($categories as $items)
                                <tr>
                                    <td>{{$loop->iteration}}</td>
                                    <td>{{ $items->category_name }}</td>


                                    <td>
                                        <a href="{{ route('admin.category.edit', $items->category_id) }}"
                                            class="btn btn-sm btn-outline-secondary"> <i
                                                class="fa-solid fa-pen-to-square"></i> </a>
                                        <button type="button" onclick="deletesweet({{ $items->category_id }})"
                                            class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                                    </td>
                                </tr>
                            @endforeach

                        </tbody>
                    </table>
                    <span>{{ $categories->links() }}</span>
                </div>
            </div>
        </div>

    </div>

    <script>
        function deletesweet(category_id) {
            Swal.fire({
                title: "Are you sure?",
                text: "You won't be able to revert this!",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, delete it!"
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: "Deleted!",
                        text: "Your file has been deleted.",
                        icon: "success"
                    });

                    setTimeout(() => {
                        location.href = "/admin/category/delete/" + category_id;
                    }, 1000);
                }
            });
        }
    </script>
@endsection

@extends(Auth::user()->role === 'superadmin' ? 'admin.master' : 'admin.adminmaster')

@section('content')

<div style="height: 100vh">
    <div class="mt-4 pe-4 ms-1 text-end">
        <a href="{{route('admin.category.services')}}">Back</a>
    </div>
    <h3 class="mb-5 mt-4">Edit Category</h3>


    <div class="d-flex justify-content-center align-items-center rounded w-50"
         style="height:300px; background-color: rgba(255, 92, 119, 0.9);">

        <div>
            <div class="card">
                        <div class="card-body shadow">
                            <form action="{{ route('admin.category.update') }}" method="post" class="p-3 rounded">
                                @csrf

                                <label for="" class="form-label text-dark fw-bold">Update Category Name</label>
                                <br><input type="text" value="{{$category->category_id}}" name="categoryid" class="invisible">
                                <input type="text" name="categoryName" value="{{ old('categoryName',$category->category_name) }}"
                                    class=" form-control @error('categoryName')
                                                is-invalid
                                            @enderror "
                                    placeholder="Enter Category Name...">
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
    </div>
</div>
@endsection

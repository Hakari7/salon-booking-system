@extends('admin.master')

@section('content')
<div>
        <h3 class="mb-5 ms-2 mt-4" style="color: var(--primary-color);">Create Promotion Information</h3>
        <div class="card mx-4">
            <form action="" method="post" enctype="multipart/form-data">
                @csrf

                <div class="card-body">

                    <div class="row">
                        <div class="col">
                            <div class="mb-3">
                                <label class="form-label">Promotion Name</label>
                                <input type="text" name="name" value="" class="form-control"
                                    placeholder="Enter Customer Name...">
                                @error('name')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                        <div class="col">
                            <div class="mb-3">
                                <label class="form-label">Promotion Code</label>
                                <select name="categoryId" id="" class="form-control ">
                                    <option value="">Enter Email</option>
                                    {{-- @foreach ($categories as $items)
                                        <option value="{{ $items->id }}"
                                            @if (old('categoryId') == $items->id) selected @endif> {{ $items->name }}
                                        </option>
                                    @endforeach --}}

                                </select>

                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col">
                            <div class="mb-3">
                                <label class="form-label">Discount Type</label>
                                <input type="number" name="price" value="" class="form-control "
                                    placeholder="Enter Phone Number">
                                {{-- @error('price')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror --}}

                            </div>
                        </div>
                        <div class="col">
                            <div class="mb-3">
                                <label class="form-label">Discount Value</label>
                                <input type="number" name="price" value="" class="form-control "
                                    placeholder="Enter Phone Number">
                                {{-- @error('price')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror --}}

                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col">
                            <div class="mb-3">
                                <label class="form-label">Start Date</label>
                                <input type="number" name="price" value="" class="form-control "
                                    placeholder="Enter Phone Number">
                                {{-- @error('price')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror --}}

                            </div>
                        </div>
                        <div class="col">
                            <div class="mb-3">
                                <label class="form-label">End Date</label>
                                <input type="number" name="price" value="" class="form-control "
                                    placeholder="Enter Phone Number">
                                {{-- @error('price')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror --}}

                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col">
                            <div class="mb-3">
                                <label class="form-label">Status</label>
                                <input type="number" name="price" value="" class="form-control "
                                    placeholder="Enter Phone Number">
                                {{-- @error('price')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror --}}

                            </div>
                        </div>
                        <div class="col">
                            <div class="mb-3">
                                <label class="form-label">Created At</label>
                                <input type="number" name="price" value="" class="form-control "
                                    placeholder="Enter Phone Number">
                                {{-- @error('price')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror --}}

                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <input type="submit" value="Create Promotion" onclick='createProduct()'
                            class=" btn btn-primary w-100 rounded shadow-sm" style="background-color: var(--primary-color);color:var(--secondary-color); border-color:var(--primary-color);">
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div>
        <h3 class="my-5" style="color: var(--primary-color);">Customer List</h3>
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr class="table-danger table-striped">
                        <th class=" py-3">ID</th>
                        <th class="py-3">Image</th>
                        <th class=" py-3">Customer Name</th>
                        <th class=" py-3">Email</th>
                        <th class=" py-3">Phone</th>
                        <th class="py-3">Address</th>
                        <th class="py-3">Provider</th>
                        <th class="py-3">Created_At</th>
                    </tr>
                </thead>
                {{-- <tbody>
                @foreach ($categories as $item)
                    <tr>
                        <td class="py-3">{{$item->category_id}}</td>
                        <td class=" py-3">{{$item->category_name}}</td>
                        <td class=" py-3" style="width: 50px;"><a href="{{route('admin.category.edit',$item->category_id)}}"><i class="fa-solid fa-pen-to-square"></i></a></td>
                        <td class=" py-3"><a href="{{route('admin.category.delete', $item->category_id)}}"><i class="fa-solid fa-trash text-danger"></i></a></td>
                    </tr>
                @endforeach
            </tbody> --}}
            </table>
        </div>
    </div>

@endsection

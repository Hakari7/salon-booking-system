@extends(Auth::user()->role === 'superadmin' ? 'admin.master' : 'admin.adminmaster')

@section('content')
    <div>
        <h3 class="mb-5 ms-2 mt-4" style="color: var(--primary-color);">Create Customer Information</h3>
        <div class="card mx-4">
            <form action="{{ route('admin.customer.create') }}" method="post" enctype="multipart/form-data">
                @csrf

                <div class="card-body">
                    <div>
                        <input type="text" name="role" value="user" id="" hidden>
                    </div>

                    <div class="row">
                        <div class="col">
                            <div class="mb-3">
                                <label class="form-label">Customer Name</label>
                                <input type="text" name="name" value=""
                                    class="form-control @error('name') is-invalid @enderror"
                                    placeholder="Enter Customer Name...">
                                @error('name')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>
                        </div>
                        <div class="col">
                            <div class="mb-3">
                                <label class="form-label">Customer Email</label>
                                <input type="text" name="email" value=""
                                    class="form-control @error('email') is-invalid @enderror"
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
                                <input type="number" name="phone" value=""
                                    class="form-control @error('phone') is-invalid @enderror"
                                    placeholder="Enter Phone Number">
                                @error('phone')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror

                            </div>
                        </div>
                        <div class="col">
                            <div class="mb-3">
                                <label class="form-label">Address</label>
                                <input type="text" name="address" value=""
                                    class="form-control @error('address') is-invalid @enderror" placeholder="Enter Address">
                                @error('address')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror

                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <input type="submit" value="Create Customer" class=" btn btn-primary w-100 rounded shadow-sm"
                            style="background-color: var(--primary-color);color:var(--secondary-color); border-color:var(--primary-color);">
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div>
        <h3 class="mt-5 mb-4" style="color: var(--primary-color);">Customer List</h3>
        <div class="table-responsive mb-5">
            <table class="table">
                <thead>
                    <tr class="table-danger table-striped">
                        <th class="py-3">No.</th>
                        <th class="py-3">Customer Name</th>
                        <th class="py-3">Email</th>
                        <th class="py-3">Phone</th>
                        <th class="py-3">Address</th>
                        <th class="py-3">Provider</th>
                        <th class="py-3">Created_At</th>
                        <th></th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>

                    @foreach ($users as $item)
                        @if ($item->role == 'user')
                            <tr>
                                <td class="py-3">{{ $loop->iteration }}</td>
                                <td class=" py-3">{{ $item->name }}</td>
                                <td class=" py-3">{{ $item->email }}</td>
                                <td class=" py-3">{{ $item->phone }}</td>
                                <td class=" py-3">{{ $item->address }}</td>
                                <td class=" py-3">{{ $item->provider }}</td>
                                <td class=" py-3">{{ $item->created_at->format('j-F-Y') }}</td>
                                <td class="py-3" style="width: 50px;">
                                    @if (Auth::user()->role === 'admin')
                                        <a href="{{ route('admin.customer.edit', $item->user_id) }}">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
                                    @elseif(Auth::user()->role === 'superadmin')
                                        <a href="{{ route('superadmin.customer.edit', $item->user_id) }}">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
                                    @endif
                                </td>
                                <td class=" py-3"><a href="{{route('admin.customer.delete',$item->user_id)}}"><i class="fa-solid fa-trash text-danger"></i></a></td>
                            </tr>
                        @endif
                    @endforeach
                </tbody>
            </table>
            <span>{{ $users->links() }}</span>
        </div>
    </div>
@endsection

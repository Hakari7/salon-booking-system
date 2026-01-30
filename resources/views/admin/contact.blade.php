@extends(Auth::user()->role === 'superadmin' ? 'admin.master' : 'admin.adminmaster')

@section('content')

    <div>
        <h3 class="mt-5 mb-4" style="color: var(--primary-color);">Contact List</h3>
        <div class="table-responsive mb-5">
            <table class="table">
                <thead>
                    <tr class="table-danger table-striped">
                        <th class="py-3">No.</th>
                        <th class="py-3">Customer Name</th>
                        <th class="py-3">Phone</th>
                        <th class="py-3">email</th>
                        <th class="py-3">Subject</th>
                        <th class="py-3">Message</th>
                        <th class="py-3">Send At</th>
                        <th></th><th></th>
                    </tr>
                </thead>
                <tbody>

                @foreach ($contacts as $item)
                    <tr>
                        <td class="py-3">{{$loop->iteration}}</td>
                        <td class=" py-3">{{$item->user_name}}</td>
                        <td class=" py-3">{{$item->phone}}</td>
                        <td class=" py-3">{{$item->email}}</td>
                        <td class=" py-3">{{$item->subject}}</td>
                        <td class=" py-3">{{$item->message}}</td>
                        <td class=" py-3">{{$item->created_at->format('j-F-Y')}}</td>
                        <td class=" py-3"><a href="{{route('admin.contact.delete',$item->contact_id)}}"><i class="fa-solid fa-trash text-danger"></i></a></td>
                    </tr>

                @endforeach
            </tbody>
            </table>
        </div>
    </div>
@endsection

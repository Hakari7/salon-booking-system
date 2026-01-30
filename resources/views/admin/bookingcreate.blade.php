@extends(Auth::user()->role === 'superadmin' ? 'admin.master' : 'admin.adminmaster')

@section('content')

<div class="container-lg mt-5" style="background-color: var(--secondary-color);">
    <h2 class="mb-4 pt-3"><i class="bi bi-calendar-check"></i> Add a Booking</h2>

    <form action="{{route('admin.adminbookingcreate')}}" id="booking-form" class="pb-5">
        @csrf
        <input type="text" name="user" value="{{Auth::user()->user_id}}" id="" hidden>

        <!-- Service -->
        <div class="mb-3">
            <label for="service" class="form-label">Service</label>
            <select id="service" name="service" class="form-select" required>
                <option value="">Select Service</option>
                @foreach ($services as $service)
                    <option value='@json(["id"=>$service->service_id,"price"=>$service->price])'>{{ $service->service_name }}</option>
                @endforeach
            </select>
        </div>

        <!-- Employee -->
        <div class="mb-3">
            <label for="employee" class="form-label">Choose Your Preferred Staff</label>
            <select id="employee" name="employee" class="form-select" required>
                <option value="">Select Employee</option>
                @foreach ($employees as $employee)
                    <option value="{{ $employee->employee_id }}">{{ $employee->employee_name }}</option>
                @endforeach
            </select>
        </div>


        <!-- Date & Time -->
        <div class="mb-3">
            <label for="booking-date" class="form-label">Date</label>
            <input type="date" name="date" id="booking-date" class="form-control" required min="{{ date('Y-m-d') }}"
        max="{{ date('Y-m-d', strtotime('+1 month')) }}">
        </div>

        <div class="mb-3">
            <label for="slot-select" class="form-label">Time Slot</label>
            <select id="slot-select" class="form-select" name='slot' required>
                <option value="">Select a time slot</option>
            </select>
        </div>

        <!-- Customer Info -->
        <h5 class="mt-4">Your Information</h5>
        <div class="mb-3">
            <input type="text" id="customer-name" name="name" placeholder="Full Name (Booking Name)" class="form-control" required>
        </div>
        <div class="mb-3">
            <input type="email" id="customer-email" name="email" placeholder="Email" class="form-control" required>
        </div>
        <div class="mb-3">
            <input type="number" id="customer-phone" name="phone" placeholder="Phone" class="form-control" required>
        </div>
        <div class="mb-3">
            <textarea id="customer-notes" name="note" placeholder="Notes (optional)" class="form-control"></textarea>
        </div>

        <button type="submit" class="btn text-white" style="background-color: var(--primary-color)">Confirm Booking</button>
    </form>
</div>

<script>
    const slotsUrl = "{{ url('/admin/employee') }}";
document.getElementById('booking-date').addEventListener('change', function () {
    let date = this.value;
    let employeeId = document.getElementById('employee').value;

    if (!employeeId) {
        alert("Please select an employee first!");
        return;
    }

    fetch(`${slotsUrl}/${employeeId}/slots?date=${date}`)
        .then(res => res.json())
        .then(slots => {
            let select = document.getElementById('slot-select');
            select.innerHTML = '<option value="">Select a time slot</option>';

            if (slots.length === 0) {
                select.innerHTML = '<option>No slots available</option>';
                return;
            }

            slots.forEach(slot => {
                let option = document.createElement('option');
                option.value = slot;
                option.textContent = slot;
                select.appendChild(option);
            });
        });
});
</script>
@if(session('success'))
    <script>
        alert("{{ session('success') }}");
    </script>
@endif
@endsection

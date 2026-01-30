@extends('user.master')

@section('content')
    <div class="container my-5">

        <div class="text-center mb-4">
            <h2 class="fw-bold">
                <i class="bi bi-calendar-check"></i> Book an Appointment
            </h2>
            <p class="text-muted">Please choose your service, staff, date & time</p>
        </div>

        {{-- STEPS --}}
        <div class="d-flex justify-content-between mb-4">
            @foreach ([1 => 'Service', 2 => 'Staff', 3 => 'Date & Time', 4 => 'Confirm'] as $i => $label)
                <div class="text-center flex-fill step-indicator {{ $i == 1 ? 'active' : '' }}"
                    data-step="{{ $i }}">
                    <div class="rounded-circle mx-auto mb-1 step-circle">{{ $i }}</div>
                    <small>{{ $label }}</small>
                </div>
            @endforeach
        </div>

        <form action="{{ route('user.userbookingcreate') }}" method="POST" id="bookingForm">
            @csrf

            {{-- Hidden Inputs --}}
            <input type="hidden" name="service_id" id="serviceInput" value="{{ old('service_id') }}">
            <input type="hidden" name="employee_id" id="employeeInput" value="{{ old('employee_id') }}">
            <input type="hidden" name="date" id="dateInput" value="{{ old('date') }}">
            <input type="hidden" name="slot" id="slotInput" value="{{ old('slot') }}">

            {{-- STEP 1: Services --}}
            <div class="booking-step" id="step1">
                <h4 class="mb-3">Select a Service</h4>
                <div class="row g-3">
                    @foreach ($services as $service)
                        <div class="col-md-4">
                            <div class="card service-card h-100 text-center" data-id="{{ $service->service_id }}">
                                <img src="{{ asset('img/' . $service->image) }}" class="card-img-top"
                                    style="height:200px;object-fit:cover">
                                <div class="card-body">
                                    <h5>{{ $service->service_name }}</h5>
                                    <p class="fw-bold">{{ $service->price }} MMK</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- STEP 2: Staff --}}
            <div class="booking-step d-none" id="step2">
                <h4 class="mb-3">Choose Staff</h4>
                <div class="row g-3">
                    @foreach ($employees as $employee)
                        <div class="col-md-4">
                            <div class="card employee-card text-center h-100" data-id="{{ $employee->employee_id }}">
                                <div class="card-body">
                                    <img src="{{ asset($employee->image) }}"
                                        style="width:100px;height:80px;object-fit:cover">
                                    <h6>{{ $employee->employee_name }}</h6>
                                    <small class="text-muted">Professional</small>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- STEP 3: Date & Time --}}
            <div class="booking-step d-none" id="step3" style="height:360px;">
                <h4 class="mb-3">Select Date & Time</h4>
                <div class="row">
                    <div class="col-md-6">
                        <input type="text" id="booking-date" class="form-control" value="{{ old('date') }}">


                    </div>
                    <div class="col-md-6">
                        <select id="slot-select" class="form-select">
                            <option value="">Click Here To Select Time Slot</option>
                        </select>
                    </div>
                </div>
            </div>


            {{-- STEP 4: User Info --}}
            <div class="booking-step d-none" id="step4">
                <h4 class="mb-3">Your Information</h4>
                <input type="text" name="name" value="{{ old('name') }}"
                    class="form-control mb-2 @error('name') is-invalid @enderror" placeholder="Full Name" required>
                @error('name')
                    <small class="text-danger">{{ $message }}</small>
                @enderror

                <input type="email" name="email" value="{{ old('email') }}"
                    class="form-control mb-2 @error('email') is-invalid @enderror" placeholder="Email" required>
                @error('email')
                    <small class="text-danger">{{ $message }}</small>
                @enderror

                <input type="number" name="phone" value="{{ old('phone') }}"
                    class="form-control mb-2 @error('phone') is-invalid @enderror" placeholder="Phone" required>
                @error('phone')
                    <small class="text-danger">{{ $message }}</small>
                @enderror

                <textarea name="note" class="form-control" placeholder="Notes (optional)">{{ old('note') }}</textarea>
            </div>

            {{-- Buttons --}}
            <div class="d-flex justify-content-between mt-4">
                <button type="button" id="prevBtn" class="btn btn-outline-secondary" disabled>Back</button>
                <button type="button" id="nextBtn" class="btn text-white" style="background-color:var(--primary-color);"
                    disabled>Next</button>
            </div>
        </form>
    </div>

    {{-- JS --}}
    <script>
        let step = 1;

        // --- Step after validation errors ---
        @if ($errors->any())
            @if ($errors->has('name') || $errors->has('email') || $errors->has('phone'))
                step = 4;
            @elseif ($errors->has('date') || $errors->has('slot')) step = 3;
            @elseif ($errors->has('employee_id')) step = 2;
            @elseif ($errors->has('service_id')) step = 1;
            @endif
        @endif

        const serviceInput = document.getElementById('serviceInput');
        const employeeInput = document.getElementById('employeeInput');
        const dateInput = document.getElementById('dateInput');
        const slotInput = document.getElementById('slotInput');
        const nextBtn = document.getElementById('nextBtn');
        const prevBtn = document.getElementById('prevBtn');

        // --- Pre-select service card ---
        if (serviceInput.value) {
            document.querySelectorAll('.service-card').forEach(card => {
                if (card.dataset.id == serviceInput.value) card.classList.add('selected');
            });
        }

        // --- Pre-select employee card ---
        if (employeeInput.value) {
            document.querySelectorAll('.employee-card').forEach(card => {
                if (card.dataset.id == employeeInput.value) card.classList.add('selected');
            });
        }

        // --- Load available slots ---
        function loadSlots(employeeId, date, selectedSlot = null) {
            if (!employeeId || !date) return;
            fetch(`/employee/${employeeId}/slots?date=${date}`)
                .then(res => res.json())
                .then(slots => {
                    const select = document.getElementById('slot-select');
                    select.innerHTML = '<option value="">Select time slot</option>';
                    if (slots.length === 0) {
                        select.innerHTML = '<option value="">No slots available</option>';
                        return;
                    }
                    slots.forEach(slot => {
                        let option = document.createElement('option');
                        option.value = slot;
                        option.textContent = slot;
                        if (slot === selectedSlot) option.selected = true;
                        select.appendChild(option);
                    });
                    if (selectedSlot) slotInput.value = selectedSlot;
                });
        }

        // --- Step navigation ---
        function showStep(n) {
            document.querySelectorAll('.booking-step').forEach(s => s.classList.add('d-none'));
            document.getElementById('step' + n).classList.remove('d-none');
            document.querySelectorAll('.step-indicator').forEach(i => i.classList.remove('active'));
            document.querySelector(`[data-step="${n}"]`).classList.add('active');
            prevBtn.disabled = n === 1;
            nextBtn.innerText = n === 4 ? 'Confirm Booking' : 'Next';
            updateNextButton();
            if (n === 3) {
                initFlatpickr();
                datePickerInstance.open();
            }
        }
        let datePickerInstance;

function initFlatpickr() {
    if (!datePickerInstance) {
        datePickerInstance = flatpickr("#booking-date", {
            minDate: "today",
            maxDate: new Date().fp_incr(30), // +30 days
            defaultDate: "{{ old('date') ?? '' }}",
            onChange: function(selectedDates, dateStr, instance) {
                dateInput.value = dateStr; // update hidden input
                updateNextButton();
            }
        });
    }
}


        function updateNextButton() {
            if (step === 1) nextBtn.disabled = !serviceInput.value;
            if (step === 2) nextBtn.disabled = !employeeInput.value;
            if (step === 3) {
                const dateVal = document.getElementById('booking-date').value;
                const slotVal = document.getElementById('slot-select').value;
                nextBtn.disabled = !dateVal || !slotVal;
                dateInput.value = dateVal;
                slotInput.value = slotVal;
            }
            if (step === 4) nextBtn.disabled = false;
        }

        // --- Card selection ---
        document.querySelectorAll('.service-card').forEach(card => {
            card.onclick = () => {
                document.querySelectorAll('.service-card').forEach(c => c.classList.remove('selected'));
                card.classList.add('selected');
                serviceInput.value = card.dataset.id;
                updateNextButton();
            }
        });

        document.querySelectorAll('.employee-card').forEach(card => {
            card.onclick = () => {
                document.querySelectorAll('.employee-card').forEach(c => c.classList.remove('selected'));
                card.classList.add('selected');
                employeeInput.value = card.dataset.id;
                updateNextButton();
                const dateVal = document.getElementById('booking-date').value;
                if (dateVal) loadSlots(employeeInput.value, dateVal);
            }
        });

        // --- Date & Slot change ---
        document.getElementById('booking-date').onchange = function() {
            dateInput.value = this.value;
            if (employeeInput.value) loadSlots(employeeInput.value, this.value);
            updateNextButton();
        }
        document.getElementById('slot-select').onchange = function() {
            slotInput.value = this.value;
            updateNextButton();
        }

        // --- Buttons ---
        nextBtn.onclick = () => {
            if (nextBtn.disabled) return;
            if (step < 4) {
                step++;
                showStep(step);
            } else {

                document.getElementById('bookingForm').submit();
                nextBtn.innerHTML = `<span class= "spinner-border spinner-border-sm"></span> Loading...`
                nextBtb.disabled = true;
            }
        };
        prevBtn.onclick = () => {
            if (step > 1) {
                step--;
                showStep(step);
            }
        }

        showStep(step);


        if (employeeInput.value && dateInput.value && slotInput.value) {
            loadSlots(employeeInput.value, dateInput.value, slotInput.value);
        }
    </script>

    @if (session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                alert("{{ session('success') }}");
            });
        </script>
    @endif

    {{-- Styles --}}
    <style>
        .step-circle {
            width: 36px;
            height: 36px;
            background: #ddd;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .step-indicator.active .step-circle {
            background: var(--primary-color);
            color: #fff;
        }

        .service-card,
        .employee-card {
            cursor: pointer;
            transition: .3s;
        }

        .selected {
            border: 2px solid var(--primary-color);
            transform: scale(1.02);
        }
    </style>
@endsection

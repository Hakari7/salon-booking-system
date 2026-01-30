@extends(Auth::user()->role === 'superadmin' ? 'admin.master' : 'admin.adminmaster')

@section('content')
    <div class="container-fluid mt-4">
        <h2>Timetables</h2>

        <div class="d-flex justify-content-center align-items-center my-4">
            <ul class="nav">

                @foreach ($allemployee as $item)
                    @csrf
                    <li class="nav-item me-3">
                        <a class="btn px-4 my-2 rounded-pill
    {{ request('employee_id') == $item->employee_id ? 'btn-primary' : 'btn-outline-primary' }}"
                            href="{{ url('admin/timetable?employee_id=' . $item->employee_id) }}">
                            <img src="{{asset($item->image)}}" alt="" class="rounded-circle" style="width: 50px;">
                            {{ $item->employee_name }}
                        </a>
                    </li>
                @endforeach
            </ul>

        </div>


        {{-- Calendar Container --}}
        <div id="calendar" style="height: 600px;"></div>
    </div>

    {{-- FullCalendar JS --}}
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var calendarEl = document.getElementById('calendar');

            var calendar = new FullCalendar.Calendar(calendarEl, {
                initialView: 'timeGridWeek',
                slotMinTime: '09:00:00',
                slotMaxTime: '18:00:00',
                timeZone: 'UTC',


                events: function(fetchInfo, successCallback, failureCallback) {
                    let employee_id = "{{ request('employee_id') }}";

                    fetch(
                            `/api/superadminbookings?start=${fetchInfo.startStr}&end=${fetchInfo.endStr}&employee_id=${employee_id}`)
                        .then(response => response.json())
                        .then(data => successCallback(data))
                        .catch(error => failureCallback(error));
                },

                slotLabelFormat: {
                    hour: '2-digit',
                    minute: '2-digit',
                    hour12: false
                },
                eventTimeFormat: {
                    hour: '2-digit',
                    minute: '2-digit',
                    hour12: false
                },


                noEventsMessage: 'No bookings for this week.'
            });

            calendar.render();
        });
    </script>
@endsection

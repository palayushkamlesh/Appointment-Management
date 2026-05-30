@extends('layouts.master')

@section('styles')
<!-- FullCalendar CSS -->
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css" rel="stylesheet">
@endsection

@section('content')
<div class="container-fluid">
    <div class="row mt-4">
        <div class="col-12">
            <h1 class="text-center">Admin Dashboard - Appointment Management</h1>
        </div>
    </div>

    <!-- Dashboard Summary Cards -->
    <div class="row text-center">
        <div class="col-md-3">
            <div class="card dashboard-card">
                <div class="card-body">
                    <i class="fas fa-calendar-check stats-icon"></i>
                    <h5 class="card-title">Total Appointments</h5>
                    <p class="card-text">120</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card dashboard-card">
                <div class="card-body">
                    <i class="fas fa-calendar-alt stats-icon"></i>
                    <h5 class="card-title">Upcoming Appointments</h5>
                    <p class="card-text">30</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card dashboard-card">
                <div class="card-body">
                    <i class="fas fa-calendar-times stats-icon"></i>
                    <h5 class="card-title">Cancelled Appointments</h5>
                    <p class="card-text">10</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card dashboard-card">
                <div class="card-body">
                    <i class="fas fa-users stats-icon"></i>
                    <h5 class="card-title">Total Users</h5>
                    <p class="card-text">50</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Calendar & Appointment Stats -->
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Appointment Calendar</h5>
                    <!-- FullCalendar Widget -->
                    <div id="calendar"></div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Appointment Statistics</h5>
                    <ul class="list-group">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Completed Appointments
                            <span class="badge badge-success badge-pill">80</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Pending Appointments
                            <span class="badge badge-warning badge-pill">20</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Cancelled Appointments
                            <span class="badge badge-danger badge-pill">10</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- User Management -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">User Management</h5>
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Appointments</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td>John Doe</td>
                                <td>john@example.com</td>
                                <td>5</td>
                                <td>
                                    <button class="btn btn-primary btn-sm">View</button>
                                    <button class="btn btn-danger btn-sm">Delete</button>
                                </td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td>Jane Smith</td>
                                <td>jane@example.com</td>
                                <td>8</td>
                                <td>
                                    <button class="btn btn-primary btn-sm">View</button>
                                    <button class="btn btn-danger btn-sm">Delete</button>
                                </td>
                            </tr>
                            <!-- Add more users dynamically here -->
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<!-- FullCalendar JS -->
<script src="https://cdn.jsdelivr.net/npm/@fullcalendar/core@5.11.3/main.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@fullcalendar/daygrid@5.11.3/main.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@fullcalendar/interaction@5.11.3/main.min.js"></script>



<script type="module">
    document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar');

    // Initialize FullCalendar
    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay'
        },
        editable: true,
        selectable: true,
        events: [
            {
                title: 'Dentist Appointment',
                start: '2024-09-20',
                color: '#28a745'
            },
            {
                title: 'Business Meeting',
                start: '2024-09-22T10:30:00',
                end: '2024-09-22T12:30:00',
                color: '#007bff'
            },
            {
                title: 'Lunch with Client',
                start: '2024-09-25T13:00:00',
                color: '#ffc107'
            }
        ]
    });

    calendar.render();
});

</script>
@endsection

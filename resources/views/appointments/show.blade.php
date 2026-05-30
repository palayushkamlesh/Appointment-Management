@extends('layouts.master')
@section('styles')
@endsection

@section('content')
<div class="card">
    <div class="card-header">
        <h4>Appointment Details</h4>
        <a href="{{route('appointments-index')}}" class="btn btn-secondary">Back to List</a>
    </div>
    <div class="card-body">
        <table class="table">
            <tr>
                <th>ID</th>
                <td>{{ $appointment->id }}</td>
            </tr>
            <tr>
                <th>Users</th>
                <td>{{ $appointment->users->first_name }}</td>
            </tr>
            <tr>
                <th>Doctors</th>
                <td>{{ $appointment->doctors->first_name }}</td>
            </tr>
            <tr>
                <th>Start Time</th>
                <td>{{ $appointment->slots->start_time }}</td>
            </tr>
            <tr>
                <th>End Time</th>
                <td>{{ $appointment->slots->end_time }}</td>
            </tr>
            <tr>
                <th>Symptom</th>
                <td>{{ $appointment->symptons }}</td>
            </tr>
            <tr>
                <th>Status</th>
                <td>{{ $appointment->status }}</td>
            </tr>
            <tr>
                <th>Location</th>
                <td>{{ $appointment->location }}</td>
            </tr>
            <tr>
                <th>Description</th>
                <td>{{ $appointment->description }}</td>
            </tr>
            <tr>
                <th>Contact Number</th>
                <td>{{ $appointment->contact }}</td>
            </tr>
            <tr>
                <th>Attachment</th>
                <td><img height="50" src="{{ asset('images/' . $appointment->attachment) }}" alt=""></td>
            </tr>
        </table>
    </div>
</div>
@endsection

@section('scripts')
@endsection

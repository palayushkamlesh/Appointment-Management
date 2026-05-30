@extends('layouts.master')
@section('styles')
@endsection
@section('content')

<div class="card">
    @if (Session::get('success'))
        <div class="alert alert-success bg-success text-light border-0 alert-dismissible fade show" role="alert">
            {{ Session::get('success') }}
        </div>
    @endif

<div class="card">
    <div class="card-header">
        <a href="{{route('patients-create')}}" class="btn btn-primary">Add Patients</a>
    </div>
    <div class="card-body">
    <table class="table" >
        <thead>
            <tr>
                <th></th>
                <th>ID</th>
                <th>FIRST NAME</th>
                <th>LAST NAME</th>
                <th>MOBILE</th>
                <th>EMAIL</th>
                <th>ADDRESS</th>
                <th>USERS</th>
                <th>ACTION</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($patients as $item)
                <tr>
                    <td> <img height="50" src="{{asset('images/'. $item->image)}}" alt=""></td>
                    <td>{{ $item->id }}</td>
                    <td>{{ $item->first_name }}</td>
                    <td>{{ $item->last_name }}</td>
                    <td>{{ $item->mobile }}</td>
                    <td>{{ $item->email }}</td>
                    <td>{{ $item->address }}</td>
                    <td>{{ $item->users->first_name }}</td>
                    <td>
                        <a href="{{ route('patients-edit', ['id' => $item->id]) }}" class="bi bi-pencil-square"></a>
                        <a href="{{ route('patients-delete', ['id' => $item->id]) }}" class="bi bi-trash"></a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    </div>
</div>
@endsection
@section('scripts')
@endsection

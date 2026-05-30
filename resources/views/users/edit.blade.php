@extends('layouts.master')
@section('styles')
@endsection
@section('content')


<div class="card">
    <div class="card-body">
      <h5 class="card-title">Users-Edit</h5>

<form action="{{route('users-update')}}" method="post" >
    @csrf
        <input type="hidden" name="id"  value="{{$users->id}}" >
  <div class="col-12">
    <label for="exampleFormControlInput1" class="form-label">First Name</label>
    <input type="text" name="first_name"  value="{{$users->first_name}}" placeholder="First Name">
  </div>

  <div class="col-12">
    <label for="exampleFormControlInput1" class="form-label">Last Name</label>
    <input type="text" name="last_name"  value="{{$users->last_name}}" placeholder="Last Name">
  </div>

  <div class="col-12">
    <label for="exampleFormControlInput1" class="form-label">Email </label>
    <input type="email" name="email"  value="{{$users->email}}" placeholder="name@example.com">
  </div>


  <div class="col-12">
    <label for="exampleFormControlInput1" class="form-label">Password</label>
    <input type="number" name="password"  value="{{$users->password}}" placeholder="*****">
  </div>

    <div class="text-center">
    <button type="submit" class="btn btn-primary btn-md" >update users</button>
      <button type="reset" class="btn btn-secondary">Reset</button>
    </div>
  </form><!-- Vertical Form -->

</div>
</div>

@endsection
@section('scripts')
@endsection
    
@extends('layouts.master')
@section('styles')
@endsection
@section('content')


<div class="card">
    <div class="card-body">
      <h5 class="card-title">Doctors-Edit</h5>

<form action="{{route('doctors-update')}}" method="post" enctype="multipart/form-data">
    @csrf
        <input type="hidden" name="id"  value="{{$doctors->id}}" >

  <div class="col-12">
    <label for="exampleFormControlInput1" class="form-label">First Name</label>
    <input type="text" name="first_name"  value="{{$doctors->first_name}}" placeholder="First Name">
  </div>

  <div class="col-12">
    <label for="exampleFormControlInput1" class="form-label">Last Name</label>
    <input type="text" name="last_name"  value="{{$doctors->last_name}}" placeholder="Last Name">
  </div>

  <div class="col-12">
    <label for="exampleFormControlInput1" class="form-label">Mobile No.</label>
    <input type="number" name="mobile"  value="{{$doctors->mobile}}" placeholder="+91 9785649535">
  </div>

  <div class="col-12">
    <label for="exampleFormControlInput1" class="form-label">Email </label>
    <input type="email" name="email"  value="{{$doctors->email}}" placeholder="name@example.com">
  </div>

  <div class="col-12">
    <label for="exampleFormControlInput1" class="form-label">Address </label>
    <input type="text" name="address"  value="{{$doctors->email}}" placeholder="B-63 Matru Bhumi ...">
  </div>

  <div class="col-12">
    <label for="exampleFormControlInput1" class="form-label">Qualification</label>
    <input type="text" name="qualification"  value="{{$doctors->qualification}}" placeholder="Certified">
  </div>

  <div class="col-12">
    <label for="exampleFormControlInput1" class="form-label">City</label>
    <input type="text" name="city"  value="{{$doctors->city}}" placeholder="Ahmedabad">
  </div>

  <div class="col-12">
    <label for="exampleFormControlInput1" class="form-label">State</label>
    <input type="text" name="state"  value="{{$doctors->state}}" placeholder="Gujarat">
  </div>

  <div class="col-12">
    <label for="exampleFormControlInput1" class="form-label">Users</label>
    <input type="text" name="users_id"  value="{{$doctors->users_id}}" placeholder="Users">
  </div>

  <div class="col-12">
    <label for="exampleFormControlInput1" class="form-label">Image </label>
    <input type="file" name="image"  value="{{$doctors->image}}" placeholder="Jpg.format">
  </div>

    <div class="text-center">
    <button type="submit" class="btn btn-primary btn-md" >update doctors</button>
      <button type="reset" class="btn btn-secondary">Reset</button>
    </div>
  </form><!-- Vertical Form -->

</div>
</div>

@endsection
@section('scripts')
@endsection
    
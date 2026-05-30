@extends('layouts.master')
@section('styles')
@endsection
@section('content')


<div class="card">
    <div class="card-body">
      <h5 class="card-title">Patients-Edit</h5>

<form action="{{route('patients-update')}}" method="post" enctype="multipart/form-data">
    @csrf
        <input type="hidden" name="id"  value="{{$patients->id}}" >

  <div class="col-12">
    <label for="exampleFormControlInput1" class="form-label">First Name</label>
    <input type="text" name="first_name"  value="{{$patients->first_name}}" placeholder="First Name">
  </div>

  <div class="col-12">
    <label for="exampleFormControlInput1" class="form-label">Last Name</label>
    <input type="text" name="last_name"  value="{{$patients->last_name}}" placeholder="Last Name">
  </div>

  <div class="col-12">
    <label for="exampleFormControlInput1" class="form-label">Mobile No.</label>
    <input type="number" name="mobile"  value="{{$patients->mobile}}" placeholder="+91 9785649535">
  </div>

  <div class="col-12">
    <label for="exampleFormControlInput1" class="form-label">Email </label>
    <input type="email" name="email"  value="{{$patients->email}}" placeholder="name@example.com">
  </div>

  <div class="col-12">
    <label for="exampleFormControlInput1" class="form-label">Address </label>
    <input type="text" name="address"  value="{{$patients->email}}" placeholder="B-63 Matru Bhumi ...">
  </div>


  <div class="col-12">
    <label for="exampleFormControlInput1" class="form-label">Users</label>
    <input type="text" name="users_id"  value="{{$patients->users_id}}" placeholder="Users">
  </div>

  <div class="col-12">
    <label for="exampleFormControlInput1" class="form-label">Image </label>
    <input type="file" name="image"  value="{{$patients->image}}" placeholder="Jpg.format">
  </div>

    <div class="text-center">
    <button type="submit" class="btn btn-primary btn-md" >update patients</button>
      <button type="reset" class="btn btn-secondary">Reset</button>
    </div>
  </form><!-- Vertical Form -->

</div>
</div>

@endsection
@section('scripts')
@endsection
    
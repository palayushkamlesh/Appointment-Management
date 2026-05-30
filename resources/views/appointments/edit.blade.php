@extends('layouts.master')
@section('styles')
@endsection
@section('content')


<div class="card">
    <div class="card-body">
      <h5 class="card-title">Appointments-Edit</h5>

<form action="{{route('appointments-update')}}" method="post" enctype="multipart/form-data">
    @csrf
        <input type="hidden" name="id"  value="{{$appointments->id}}" >

  <div class="col-12">
    <label for="exampleFormControlInput1" class="form-label">Users</label>
    <input type="text" name="users_id"  value="{{$appointments->users_id}}" placeholder="Users">
  </div>

  <div class="col-12">
    <label for="exampleFormControlInput1" class="form-label">Doctors</label>
    <input type="text" name="doctors_id"  value="{{$appointments->doctors_id}}" placeholder="Doctors">
  </div>

  <div class="col-12">
    <label for="exampleFormControlInput1" class="form-label">Slots</label>
    <input type="text" name="slots_id"  value="{{$appointments->slots_id}}" placeholder="Slots">
  </div>

  <div class="col-12">
    <label for="exampleFormControlInput1" class="form-label">Sympton</label>
    <input type="text" name="symptons"  value="{{$appointments->symptons}}" placeholder="Malaria">
  </div>

  <div class="col-12">
    <label for="exampleFormControlInput1" class="form-label">Status</label>
    <input type="text" name="status"  value="{{$appointments->status}}" placeholder="Completed">
  </div>

  <div class="col-12">
    <label for="exampleFormControlInput1" class="form-label">Location</label>
    <input type="text" name="location"  value="{{$appointments->location}}" placeholder="Navrangpura">
  </div>

  <div class="col-12">
    <label for="exampleFormControlInput1" class="form-label">Prescription</label>
    <input type="text" name="description"  value="{{$appointments->description}}" placeholder="Your Note">
  </div>

  <div class="col-12">
    <label for="exampleFormControlInput1" class="form-label">Contact Number</label>
    <input type="number" name="contact"  value="{{$appointments->contact}}" placeholder="+91 *******">
  </div>

  <div class="col-12">
    <label for="exampleFormControlInput1" class="form-label">Attachment </label>
    <input type="file" name="attachment"  value="{{$appointments->attachment}}" placeholder="Upload your file">
  </div>

    <div class="text-center">
    <button type="submit" class="btn btn-primary btn-md" >update appointments</button>
      <button type="reset" class="btn btn-secondary">Reset</button>
    </div>
  </form><!-- Vertical Form -->

</div>
</div>

@endsection
@section('scripts')
@endsection
    
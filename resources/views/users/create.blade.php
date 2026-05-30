@extends('layouts.master')
@section('styles')
@endsection
@section('content')

<div class="card">
    <div class="card-body">
      <h5 class="card-title">Users-Create</h5>

      <!-- Vertical Form -->
      <form action="{{route('users-store')}}" method="post" > 
        @csrf

      <div class="col-12">
        <label for="exampleFormControlInput1" class="form-label">First Name</label>
        <input type="text" name="first_name" class="form-control" id="exampleFormControlInput1" placeholder="First Name">
      </div>

      <div class="col-12">
        <label for="exampleFormControlInput1" class="form-label">Last Name</label>
        <input type="text" name="last_name" class="form-control" id="exampleFormControlInput1" placeholder="Last Name">
      </div>

      <div class="col-12">
        <label for="exampleFormControlInput1" class="form-label">Email </label>
        <input type="email" name="email" class="form-control" id="exampleFormControlInput1" placeholder="name@example.com">
      </div>

      <div class="col-12">
        <label for="exampleFormControlInput1" class="form-label">Password </label>
        <input type="number" name="password" class="form-control" id="exampleFormControlInput1" placeholder="*********">
      </div>
    
        <div class="text-center">
        <button type="submit" class="btn btn-primary btn-md" name="submit">add users</button>
          <button type="reset" class="btn btn-secondary">Reset</button>
        </div>
      </form><!-- Vertical Form -->

    </div>
</div>
    @endsection
    @section('scripts')
    @endsection
    
@extends('layouts.master')
@section('styles')
@endsection
@section('content')

<div class="card">
    <div class="card-body">
      <h5 class="card-title">Doctors-Create</h5>

      <!-- Vertical Form -->
      <form action="{{route('doctors-store')}}" method="post" enctype="multipart/form-data">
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
        <label for="exampleFormControlInput1" class="form-label">Mobile No. </label>
        <input type="number" name="mobile" class="form-control" id="exampleFormControlInput1" placeholder="+91 *********">
      </div>

      <div class="col-12">
        <label for="exampleFormControlInput1" class="form-label">Email </label>
        <input type="email" name="email" class="form-control" id="exampleFormControlInput1" placeholder="name@example.com">
      </div>

      <div class="col-12">
        <label for="exampleFormControlInput1" class="form-label">Address </label>
        <input type="text" name="address" class="form-control" id="exampleFormControlInput1" placeholder="B-63 Matru Bhumi ...">
      </div>

      <div class="col-12">
        <label for="exampleFormControlInput1" class="form-label">Qualification</label>
        <input type="text" name="qualification" class="form-control" id="exampleFormControlInput1" placeholder="Certified">
      </div>

      <div class="col-12">
        <label for="exampleFormControlInput1" class="form-label">City</label>
        <input type="text" name="city" class="form-control" id="exampleFormControlInput1" placeholder="Ahmedabad">
      </div>

      <div class="col-12">
        <label for="exampleFormControlInput1" class="form-label">State</label>
        <input type="text" name="state" class="form-control" id="exampleFormControlInput1" placeholder="Gujarat">
      </div>

      <div class="col-12">
        <label for="exampleFormControlInput1" class="form-label">Users</label>
        <select name="users_id" id="" class="form-control" >
            @foreach ($users as $item)
                <option value="{{ $item->id }}">{{ $item->first_name }}</option>
            @endforeach
        </select>
    </div>

      <div class="col-12">
        <label for="exampleFormControlInput1" class="form-label">Image</label>
        <input type="file" name="image" class="form-control" id="exampleFormControlInput1" placeholder="Image">
      </div>
        
    
        <div class="text-center">
        <button type="submit" class="btn btn-primary btn-md" name="submit">add doctors</button>
          <button type="reset" class="btn btn-secondary">Reset</button>
        </div>
      </form><!-- Vertical Form -->

    </div>
</div>
    @endsection
    @section('scripts')
    @endsection
    
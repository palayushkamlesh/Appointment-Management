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

    </div>
    <div class="card-body">
    <table class="table" style="display: inline-block; overflow: auto;">
       
    </table>

    </div>
</div>
@endsection
@section('scripts')
@endsection

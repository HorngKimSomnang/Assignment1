@extends('layouts.app')
@section('title', 'Edit Customer')
@section('content')
  <div class="col-md-4">
    <label for="name" class="form-label">Name</label>
    <input type="text" class="form-control" readonly id="name" value="{{ $customer->name }}">
  </div>
  <div class="col-md-4">
    <label for="tel" class="form-label">Tel</label>
    <input type="text" class="form-control" readonly id="tel" value="{{ $customer->tel }}">
  </div>
@endsection
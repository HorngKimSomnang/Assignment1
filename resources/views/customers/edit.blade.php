@extends('layouts.app')
@section('title', 'Edit Customer')
@section('content')
<form method="POST" action="{{ route('customers.update', $customer->cid) }}" class="row g-3 needs-validation">
  @csrf
  @method('put')
  <div class="col-md-4">
    <label for="name" class="form-label">Name</label>
    <input type="text" class="form-control" name="name" id="name" value="{{ $customer->name }}" placeholder="Enter Name" required>
  </div>
  <div class="col-md-4">
    <label for="tel" class="form-label">Tel</label>
    <input type="text" class="form-control" name="tel"  id="tel" value="{{ $customer->tel }}"  placeholder="Enter Tel" required>
  </div>
  <div class="col-12">
    <button class="btn btn-primary" type="submit">UPDATE</button>
  </div>
</form>
@endsection
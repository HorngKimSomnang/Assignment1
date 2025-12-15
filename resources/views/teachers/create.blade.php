@extends('layouts.app')
@section('title', 'Create Teacher')
@section('content')
<form method="POST" action="{{ route('teachers.store') }}" class="row g-3 needs-validation">
  @csrf
  <div class="col-md-4">
    <label for="name" class="form-label">Name</label>
    <input type="text" class="form-control" name="name" id="name" placeholder="Enter Name" required>
  </div>
  <div class="col-md-4">
    <label for="tel" class="form-label">Tel</label>
    <input type="number" class="form-control" name="tel"  id="tel" placeholder="Enter Tel" required>
  </div>
  <div class="col-12">
    <button class="btn btn-primary" type="submit">SAVE</button>
     <a href="{{ route('teachers.index') }}" class="btn btn-secondary">Back</a>
  </div>
</form>
@endsection

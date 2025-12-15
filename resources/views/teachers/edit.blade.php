@extends('layouts.app')
@section('title', 'Edit Teacher')
@section('content')
    <form method="POST" action="{{ route('teachers.update', $teacher->tid) }}" class="row g-3 needs-validation">
        @csrf
        @method('put')
        <div class="col-md-4">
            <label for="name" class="form-label">Name</label>
            <input type="text" class="form-control" name="name" id="name" value="{{ $teacher->name }}"
                placeholder="Enter Name" required>
        </div>
        <div class="col-md-4">
            <label for="tel" class="form-label">Tel</label>
            <input type="text" class="form-control" name="tel" id="tel" value="{{ $teacher->tel }}"
                placeholder="Enter Tel" required>
        </div>
        <div class="col-12">
            <button class="btn btn-primary" type="submit">UPDATE</button>
            <a href="{{ route('teachers.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </form>
@endsection

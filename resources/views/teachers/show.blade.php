@extends('layouts.app')

@section('title', 'Show Teacher')

@section('content')
    <div class="row g-3">

        <div class="col-md-4">
            <label class="form-label">Name</label>
            <input type="text" class="form-control" value="{{ $teacher->name }}" readonly>
        </div>

        <div class="col-md-4">
            <label class="form-label">Tel</label>
            <input type="text" class="form-control" value="{{ $teacher->tel }}" readonly>
        </div>

        <div class="col-12 mt-3">
            <a href="{{ route('teachers.index') }}" class="btn btn-secondary">Back</a>
        </div>

    </div>
@endsection

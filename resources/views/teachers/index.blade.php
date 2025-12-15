@extends('layouts.app')

@section('title', 'Teacher List')

@section('content')
<a href="{{ route('teachers.create') }}" class="btn btn-primary mb-3">Add Teacher</a>

<table class="table table-bordered">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Tel</th>
        <th>Action</th>
    </tr>

    @foreach($teachers as $teacher)
    <tr>
        <td>{{ $teacher->tid }}</td>
        <td>{{ $teacher->name }}</td>
        <td>{{ $teacher->tel }}</td>
        <td>
            <a href="{{ route('teachers.show',$teacher->tid) }}" class="btn btn-info btn-sm">View</a>
            <a href="{{ route('teachers.edit',$teacher->tid) }}" class="btn btn-warning btn-sm">Edit</a>

            <form action="{{ route('teachers.destroy',$teacher->tid) }}" method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button type="button" class="btn btn-danger btn-sm btn-delete">
                    Delete
                </button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
{{ $teachers->links('pagination::bootstrap-5') }}
@endsection

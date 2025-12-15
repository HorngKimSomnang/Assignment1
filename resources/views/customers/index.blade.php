@extends('layouts.app')
@section('title', 'Customer List')
@section('content')
<a href="{{ route('customers.create') }}" class="btn btn-primary mb-3 mt-3">CREATE  CUSTOMER</a>
<table class="table table-hover">
  <thead class="table-primary">
    <th>CID</th>
    <th>Name</th>
    <th>Tel</th>
    <th>Action</th>
  </thead>
  <tbody class="table-light">
    @foreach ($customers as $customer)
    <tr>
      <td>{{ $customer->cid }}</td>
      <td>{{ $customer->name }}</td>
      <td>{{ $customer->tel }}</td>
      <td><a href="{{ route('customers.show', $customer->cid) }}" class="btn btn-info">View</a>
        <a href="{{ route('customers.edit', $customer->cid) }}" class="btn btn-primary">Edit</a>
        <form action="{{ route('customers.destroy', $customer->cid) }}" method="POST" class="d-inline">
          @csrf
          @method('DELETE')
          <button type="button" class="btn btn-danger btn-delete">Delete</button>
        </form>
      </td>
    </tr>
    @endforeach
  </tbody>
</table>
{{ $customers->links('pagination::bootstrap-5') }}
@endsection
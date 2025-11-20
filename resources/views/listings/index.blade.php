@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h2>Listings</h2>
    <a href="{{ route('listings.create') }}" class="btn btn-success">Create Listing</a>
</div>

<table class="table table-striped">
    <thead>
        <tr>
            <th>Title</th>
            <th>Board</th>
            <th>Price</th>
            <th>Seller</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        @foreach($listings as $listing)
            <tr>
                <td><a href="{{ route('listings.show', $listing) }}">{{ $listing->title }}</a></td>
                <td>{{ $listing->board->name ?? '-' }}</td>
                <td>${{ number_format($listing->price,2) }}</td>
                <td>{{ $listing->user->name ?? 'Unknown' }}</td>
                <td>
                    <a href="{{ route('listings.edit', $listing) }}" class="btn btn-sm btn-primary">Edit</a>
                    <form action="{{ route('listings.destroy', $listing) }}" method="POST" style="display:inline-block">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-sm btn-danger" onclick="return confirm('Delete?')">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>

{{ $listings->links() }}
@endsection

@extends('layouts.app')

@section('content')
<h2>Edit Listing</h2>
<form action="{{ route('listings.update', $listing) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label class="form-label">Title</label>
        <input type="text" name="title" class="form-control" value="{{ old('title', $listing->title) }}">
    </div>
    <div class="mb-3">
        <label class="form-label">Board</label>
        <select name="board_id" class="form-select">
            @foreach($boards as $board)
                <option value="{{ $board->id }}" {{ $board->id == $listing->board_id ? 'selected' : '' }}>{{ $board->name }} — {{ $board->brand }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Price</label>
        <input type="number" step="0.01" name="price" class="form-control" value="{{ old('price', $listing->price) }}">
    </div>
    <div class="mb-3">
        <label class="form-label">Condition</label>
        <input type="text" name="condition" class="form-control" value="{{ old('condition', $listing->condition) }}">
    </div>
    <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control">{{ old('description', $listing->description) }}</textarea>
    </div>
    <button class="btn btn-primary">Update</button>
</form>
@endsection

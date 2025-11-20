@extends('layouts.app')

@section('content')
<h2>Create Listing</h2>

@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('listings.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label class="form-label">Title</label>
        <input type="text" name="title" class="form-control" value="{{ old('title') }}">
    </div>
    <div class="mb-3">
        <label class="form-label">Board</label>
        <select name="board_id" class="form-select">
            @foreach($boards as $board)
                <option value="{{ $board->id }}">{{ $board->name }} — {{ $board->brand }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Price</label>
        <input type="number" step="0.01" name="price" class="form-control" value="{{ old('price', 0) }}">
    </div>
    <div class="mb-3">
        <label class="form-label">Condition</label>
        <input type="text" name="condition" class="form-control" value="{{ old('condition','used') }}">
    </div>
    <div class="mb-3">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control">{{ old('description') }}</textarea>
    </div>
    <button class="btn btn-primary">Save</button>
</form>
@endsection

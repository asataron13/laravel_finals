@extends('layouts.app')

@section('content')
<div class="card">
  <div class="card-body">
    <h3 class="card-title">{{ $listing->title }}</h3>
    <h6 class="card-subtitle mb-2 text-muted">{{ $listing->board->name ?? '' }} — ${{ number_format($listing->price,2) }}</h6>
    <p class="card-text">{{ $listing->description }}</p>
    <p class="text-muted">Seller: {{ $listing->user->name ?? 'Unknown' }} | Condition: {{ $listing->condition }}</p>
    <a href="{{ route('listings.index') }}" class="btn btn-secondary">Back</a>
    <a href="{{ route('listings.edit', $listing) }}" class="btn btn-primary">Edit</a>
  </div>
</div>
@endsection

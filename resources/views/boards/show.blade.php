@extends('layouts.app')

@section('content')
<h2>{{ $board->name }} — {{ $board->brand }}</h2>
<p>{{ $board->description }}</p>
<h4 class="mt-4">Listings for this board</h4>
<ul class="list-group">
    @foreach($board->listings as $listing)
        <li class="list-group-item">
            <a href="{{ route('listings.show', $listing) }}">{{ $listing->title }}</a> — ${{ number_format($listing->price,2) }}
        </li>
    @endforeach
</ul>
@endsection

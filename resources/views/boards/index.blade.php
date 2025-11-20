@extends('layouts.app')

@section('content')
<h2>Boards</h2>
<ul class="list-group">
    @foreach($boards as $board)
        <li class="list-group-item d-flex justify-content-between align-items-center">
            <div>
                <strong>{{ $board->name }}</strong> — {{ $board->brand }} <small class="text-muted">({{ $board->size }})</small>
            </div>
            <a href="#" class="btn btn-sm btn-outline-primary">View listings</a>
        </li>
    @endforeach
</ul>
@endsection

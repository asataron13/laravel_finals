@extends('layouts.app')

@section('content')
<div class="jumbotron p-5 bg-light rounded">
    <h1 class="display-5">Welcome to SkateSwap</h1>
    <p class="lead"></p>
    <hr class="my-4">
    <p>Browse boards and listings or create your own.</p>
    <a class="btn btn-primary btn-lg" href="{{ route('listings.index') }}" role="button">Browse Listings</a>
</div>
@endsection

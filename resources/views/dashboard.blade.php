@extends('layout')
@section('content')
<h1>Welcome, {{ auth()->user()->name }}</h1>
<p>Role: {{ auth()->user()->role }}</p>
<p><a href="{{ route('requests.index') }}">Document requests</a></p>
<form method="POST" action="{{ route('logout') }}">
    @csrf
    <button>Log out</button>
</form>
@endsection

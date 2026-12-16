@extends('layout')
@section('content')
<h1>Log in</h1>
<form method="POST" action="{{ route('login') }}">
    @csrf
    <label>Email <input type="email" name="email" value="{{ old('email') }}" required></label>
    <label>Password <input type="password" name="password" required></label>
    <button>Log in</button>
</form>
<a href="{{ route('register') }}">Create an account</a>
@endsection
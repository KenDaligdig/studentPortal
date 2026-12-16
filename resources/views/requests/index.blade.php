@extends('layout')
@section('content')
<h1>Document requests</h1>
<p>
    @if (auth()->user()->role === 'student')
        <a href="{{ route('requests.create') }}">New request</a> |
    @endif
    <a href="{{ route('dashboard') }}">Dashboard</a>
</p>
<form method="GET">
    <input name="search" placeholder="Search type or purpose" value="{{ request('search') }}">
    <select name="status">
        <option value="">All statuses</option>
        @foreach (['pending', 'approved', 'rejected'] as $s)
            <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
        @endforeach
    </select>
    <button>Search</button>
</form>
@forelse ($docs as $doc)
    <hr>
    <p><strong>{{ $doc->type }}</strong> ({{ $doc->status }}) by {{ $doc->user->name }}<br>{{ $doc->purpose }}</p>
    @if ($doc->attachment_path)
        <p><a href="{{ route('requests.file', $doc) }}">Download attachment</a></p>
    @endif
    @can('update', $doc)
        <a href="{{ route('requests.edit', $doc) }}">Edit</a>
        <form method="POST" action="{{ route('requests.destroy', $doc) }}">
            @csrf @method('DELETE')
            <button>Delete</button>
        </form>
    @endcan
    @if (auth()->user()->role === 'admin' && $doc->status === 'pending')
        <form method="POST" action="{{ route('requests.status', $doc) }}">
            @csrf @method('PATCH')
            <button name="status" value="approved">Approve</button>
            <button name="status" value="rejected">Reject</button>
        </form>
    @endif
@empty
    <p>No requests found.</p>
@endforelse
{{ $docs->links('pagination::simple-tailwind') }}
@endsection
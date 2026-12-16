@extends('layout')
@section('size', 'wide')
@section('content')
<h1>Document requests</h1>
@if (auth()->user()->role === 'student')
    <a class="button" href="{{ route('requests.create') }}">New request</a>
@endif
<form method="GET" class="toolbar">
    <input name="search" placeholder="Search type or purpose" value="{{ request('search') }}">
    <select name="status">
        <option value="">All statuses</option>
        @foreach (['pending', 'approved', 'rejected'] as $s)
            <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
        @endforeach
    </select>
    <button>Search</button>
</form>
<div class="table-wrap">
<table>
    <tr><th>Type</th><th>Purpose</th><th>Student</th><th>Status</th><th>Actions</th></tr>
    @forelse ($docs as $doc)
        <tr>
            <td>{{ $doc->label() }}</td>
            <td>{{ $doc->purpose }}</td>
            <td>{{ $doc->user->name }}</td>
            <td>{{ ucfirst($doc->status) }}</td>
            <td>
                <div class="actions">
                    @if ($doc->attachment_path)
                        <a href="{{ route('requests.file', $doc) }}">File</a>
                    @endif
                    @if (auth()->user()->role === 'admin')
                        @can('update', $doc)
                            <a href="{{ route('requests.edit', $doc) }}">Edit</a>
                        @endcan
                    @endif
                    @can('delete', $doc)
                        <form method="POST" action="{{ route('requests.destroy', $doc) }}" onsubmit="return confirm('Delete this request?')">
                            @csrf @method('DELETE')
                            <button class="danger">Delete</button>
                        </form>
                    @endcan
                    @if (auth()->user()->role === 'admin' && $doc->status === 'pending')
                        <form method="POST" action="{{ route('requests.status', $doc) }}">
                            @csrf @method('PATCH')
                            <button name="status" value="approved">Approve</button>
                            <button class="danger" name="status" value="rejected">Reject</button>
                        </form>
                    @endif
                </div>
            </td>
        </tr>
    @empty
        <tr><td colspan="5">No requests found.</td></tr>
    @endforelse
</table>
</div>
{{ $docs->links('pagination::simple-tailwind') }}
@endsection
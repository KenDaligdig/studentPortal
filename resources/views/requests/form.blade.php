@extends('layout')
@section('content')
<h1>{{ $doc->exists ? 'Edit request' : 'New request' }}</h1>
<form method="POST" enctype="multipart/form-data"
      action="{{ $doc->exists ? route('requests.update', $doc) : route('requests.store') }}">
    @csrf
    @if ($doc->exists) @method('PUT') @endif
    <label>Type
        <select name="type">
            @foreach (\App\Models\DocumentRequest::TYPES as $type)
                <option @selected(old('type', $doc->type) === $type)>{{ $type }}</option>
            @endforeach
        </select>
    </label>
    <label>Purpose <textarea name="purpose" maxlength="500" required>{{ old('purpose', $doc->purpose) }}</textarea></label>
    <label>Attachment (JPG, PNG or PDF, up to 2 MB) <input type="file" name="attachment"></label>
    <button>Save request</button>
</form>
<a href="{{ route('requests.index') }}">Back</a>
@endsection
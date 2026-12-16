<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\DocumentRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class DocumentRequestController extends Controller
{
    private function check(string $ability, DocumentRequest|string $target): void
    {
        if (Gate::denies($ability, $target)) {
            ActivityLog::record("blocked_$ability");
            abort(403, 'Not allowed.');
        }
    }

    private function format(DocumentRequest $doc): array
    {
        return $doc->only('id', 'type', 'other_type', 'purpose', 'status', 'created_at')
            + [
                'has_attachment' => (bool) $doc->attachment_path,
                'can_review' => auth()->user()?->role === 'admin',
            ];
    }

    public function index(Request $request)
    {
        $user = $request->user();

        return DocumentRequest::query()
            ->when($user->role !== 'admin', fn ($q) => $q->where('user_id', $user->id))
            ->latest()->get()->map(fn ($d) => $this->format($d));
    }

    public function show(DocumentRequest $doc)
    {
        $this->check('view', $doc);

        return $this->format($doc);
    }

    public function store(Request $request)
    {
        abort_unless($request->user()->role === 'student', 403, 'Only students can create requests.');

        return response()->json($this->format($this->save($request, new DocumentRequest)), 201);
    }

    public function update(Request $request, DocumentRequest $doc)
    {
        $this->check('update', $doc);

        return $this->format($this->save($request, $doc));
    }

    public function status(Request $request, DocumentRequest $doc)
    {
        $this->check('review', DocumentRequest::class);
        abort_unless($doc->status === 'pending', 403, 'This request was already reviewed.');

        $data = $request->validate([
            'status' => ['required', Rule::in(['approved', 'rejected'])],
        ]);
        $doc->forceFill($data)->save();
        ActivityLog::record("request_{$data['status']}");

        return $this->format($doc->refresh());
    }

    public function destroy(DocumentRequest $doc)
    {
        $this->check('delete', $doc);
        if ($doc->attachment_path) {
            Storage::disk('local')->delete($doc->attachment_path);
        }
        $doc->delete();
        ActivityLog::record('request_deleted');

        return ['message' => 'Deleted.'];
    }

    private function save(Request $request, DocumentRequest $doc): DocumentRequest
    {
        $data = $request->validate([
            'type' => ['required', Rule::in(DocumentRequest::TYPES)],
            'other_type' => ['nullable', 'required_if:type,Others', 'string', 'max:100'],
            'purpose' => ['required', 'string', 'max:500'],
            'attachment' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
        ]);

        $data['other_type'] = $data['type'] === 'Others' ? ($data['other_type'] ?? null) : null;

        $doc->fill($data);
        $doc->user_id ??= $request->user()->id;

        if ($request->hasFile('attachment')) {
            if ($doc->attachment_path) {
                Storage::disk('local')->delete($doc->attachment_path);
            }
            $doc->attachment_path = $request->file('attachment')->store('attachments', 'local');
        }

        $doc->save();
        ActivityLog::record('request_saved');

        return $doc->refresh();
    }
}

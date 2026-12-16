<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\DocumentRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class DocumentRequestController extends Controller
{
    private function check(string $ability, $target): void
    {
        if (Gate::denies($ability, $target)) {
            ActivityLog::record("blocked_$ability");
            abort(403);
        }
    }

    private function studentsOnly(Request $request): void
    {
        if ($request->user()->role !== 'student') {
            ActivityLog::record('blocked_create');
            abort(403, 'Only students can create requests.');
        }
    }

    public function index(Request $request)
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', Rule::in(['pending', 'approved', 'rejected'])],
        ]);
        $user = $request->user();

        $docs = DocumentRequest::with('user')
            ->when($user->role !== 'admin', fn ($q) => $q->where('user_id', $user->id))
            ->when($filters['status'] ?? null, fn ($q, $s) => $q->where('status', $s))
            ->when($filters['search'] ?? null, fn ($q, $s) => $q->where(
                fn ($w) => $w->where('type', 'like', "%$s%")
                    ->orWhere('other_type', 'like', "%$s%")
                    ->orWhere('purpose', 'like', "%$s%")
            ))
            ->latest()->paginate(10)->withQueryString();

        return view('requests.index', compact('docs'));
    }

    public function create(Request $request)
    {
        $this->studentsOnly($request);

        return view('requests.form', ['doc' => new DocumentRequest]);
    }

    public function store(Request $request)
    {
        $this->studentsOnly($request);
        $this->save($request, new DocumentRequest);

        return redirect()->route('requests.index')->with('success', 'Request saved.');
    }

    public function edit(DocumentRequest $doc)
    {
        $this->check('update', $doc);

        return view('requests.form', compact('doc'));
    }

    public function update(Request $request, DocumentRequest $doc)
    {
        $this->check('update', $doc);
        $this->save($request, $doc);

        return redirect()->route('requests.index')->with('success', 'Request updated.');
    }

    public function destroy(DocumentRequest $doc)
    {
        $this->check('delete', $doc);
        if ($doc->attachment_path) {
            Storage::disk('local')->delete($doc->attachment_path);
        }
        $doc->delete();
        ActivityLog::record('request_deleted');

        return back()->with('success', 'Request deleted.');
    }

    public function status(Request $request, DocumentRequest $doc)
    {
        $this->check('review', DocumentRequest::class);
        abort_unless($doc->status === 'pending', 403, 'This request was already reviewed.');

        $data = $request->validate(['status' => ['required', Rule::in(['approved', 'rejected'])]]);
        $doc->forceFill($data)->save();
        ActivityLog::record("request_{$data['status']}");

        return back()->with('success', "Request {$data['status']}.");
    }

    public function file(DocumentRequest $doc)
    {
        $this->check('view', $doc);
        abort_unless($doc->attachment_path, 404);

        return Storage::disk('local')->download($doc->attachment_path);
    }

    private function save(Request $request, DocumentRequest $doc): void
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
    }
}

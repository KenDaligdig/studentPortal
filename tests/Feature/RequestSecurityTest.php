<?php

use App\Models\DocumentRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('request content is escaped when rendered in the web portal', function () {
    $student = User::factory()->create();
    $payload = '<script>alert("xss")</script>';
    $doc = new DocumentRequest([
        'type' => 'Grades Copy',
        'purpose' => $payload,
    ]);
    $doc->user()->associate($student);
    $doc->save();

    $this->actingAs($student)
        ->get('/requests')
        ->assertOk()
        ->assertSee(e($payload), false)
        ->assertDontSee($payload, false);
});

test('students keep the new request link and can see Delete but not Edit', function () {
    $student = User::factory()->create();
    $student->forceFill(['role' => 'student'])->save();
    $doc = new DocumentRequest([
        'type' => 'Grades Copy',
        'purpose' => 'Scholarship application',
    ]);
    $doc->user()->associate($student);
    $doc->save();

    $this->actingAs($student)
        ->get('/requests')
        ->assertOk()
        ->assertSee(route('requests.create'), false)
        ->assertDontSee('>Edit</a>', false)
        ->assertSee('>Delete</button>', false);
});

test('students are rate limited when creating API requests', function () {
    $student = User::factory()->create();
    $student->forceFill(['role' => 'student'])->save();
    expect($student->fresh()->role)->toBe('student');
    $payload = [
        'type' => 'Grades Copy',
        'purpose' => 'Scholarship application',
    ];

    foreach (range(1, 5) as $attempt) {
        $this->actingAs($student, 'sanctum')
            ->postJson('/api/requests', $payload)
            ->assertCreated();
    }

    $this->postJson('/api/requests', $payload)
        ->assertTooManyRequests();
});

test('admins cannot edit document requests', function () {
    $admin = User::factory()->create();
    $admin->forceFill(['role' => 'admin'])->save();
    $student = User::factory()->create();
    $student->forceFill(['role' => 'student'])->save();
    $doc = new DocumentRequest([
        'type' => 'Grades Copy',
        'purpose' => 'Original purpose',
    ]);
    $doc->user()->associate($student);
    $doc->save();

    $this->actingAs($admin)
        ->get('/requests')
        ->assertOk()
        ->assertDontSee('requests/'.$doc->id.'/edit');

    $this->patch("/requests/{$doc->id}", [
        'type' => 'Grades Copy',
        'purpose' => 'Updated purpose',
    ])
        ->assertForbidden();
});

test('students can update and delete their pending requests without seeing Edit', function () {
    $student = User::factory()->create();
    $student->forceFill(['role' => 'student'])->save();
    $doc = new DocumentRequest([
        'type' => 'Grades Copy',
        'purpose' => 'Original purpose',
        'status' => 'pending',
    ]);
    $doc->user()->associate($student);
    $doc->save();

    $this->actingAs($student)
        ->get('/requests')
        ->assertOk()
        ->assertSee(route('requests.create'), false)
        ->assertDontSee('requests/'.$doc->id.'/edit')
        ->assertSee('>Delete</button>', false);

    $this->patch("/requests/{$doc->id}", [
        'type' => 'Grades Copy',
        'purpose' => 'Updated purpose',
    ])
        ->assertRedirect('/requests');

    expect($doc->fresh()->purpose)->toBe('Updated purpose');

    $this->from('/requests')
        ->delete(route('requests.destroy', $doc))
        ->assertRedirect('/requests');

    $this->assertDatabaseMissing('document_requests', ['id' => $doc->id]);
});

test('students can delete their own pending requests through the mobile API', function () {
    $student = User::factory()->create();
    $student->forceFill(['role' => 'student'])->save();
    $doc = new DocumentRequest([
        'type' => 'Grades Copy',
        'purpose' => 'Scholarship application',
    ]);
    $doc->user()->associate($student);
    $doc->save();

    $this->actingAs($student, 'sanctum')
        ->deleteJson("/api/requests/{$doc->id}")
        ->assertOk()
        ->assertJsonPath('message', 'Deleted.');

    $this->assertDatabaseMissing('document_requests', ['id' => $doc->id]);
});

test('admins can delete reviewed requests through the mobile API', function () {
    $admin = User::factory()->create();
    $admin->forceFill(['role' => 'admin'])->save();
    $student = User::factory()->create();
    $student->forceFill(['role' => 'student'])->save();
    $doc = new DocumentRequest([
        'type' => 'Grades Copy',
        'purpose' => 'Scholarship application',
        'status' => 'approved',
    ]);
    $doc->user()->associate($student);
    $doc->save();

    $this->actingAs($admin, 'sanctum')
        ->deleteJson("/api/requests/{$doc->id}")
        ->assertOk()
        ->assertJsonPath('message', 'Deleted.');

    $this->assertDatabaseMissing('document_requests', ['id' => $doc->id]);
});

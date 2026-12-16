<?php

use App\Models\DocumentRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('admins can approve or reject pending requests', function (string $status) {
    $admin = User::factory()->create();
    $admin->forceFill(['role' => 'admin'])->save();
    $student = User::factory()->create();
    $doc = new DocumentRequest([
        'type' => 'Grades Copy',
        'purpose' => 'Scholarship application',
    ]);
    $doc->user()->associate($student);
    $doc->save();

    $this->actingAs($admin, 'sanctum')
        ->patchJson("/api/requests/{$doc->id}/status", ['status' => $status])
        ->assertOk()
        ->assertJsonPath('status', $status)
        ->assertJsonPath('can_review', true);

    $this->assertDatabaseHas('document_requests', [
        'id' => $doc->id,
        'status' => $status,
    ]);

    $this->patchJson("/api/requests/{$doc->id}/status", [
        'status' => $status === 'approved' ? 'rejected' : 'approved',
    ])->assertForbidden();
})->with(['approved', 'rejected']);

test('students cannot review requests and are not given review permission', function () {
    $student = User::factory()->create();
    $doc = new DocumentRequest([
        'type' => 'Grades Copy',
        'purpose' => 'Scholarship application',
    ]);
    $doc->user()->associate($student);
    $doc->save();

    $this->actingAs($student, 'sanctum')
        ->getJson('/api/requests')
        ->assertOk()
        ->assertJsonPath('0.can_review', false);

    $this->patchJson("/api/requests/{$doc->id}/status", ['status' => 'approved'])
        ->assertForbidden();
});

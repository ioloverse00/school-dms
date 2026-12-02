<?php

namespace Tests\Feature;

use App\Models\DocumentRequest;
use App\Models\DocumentType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class RequestFeedbackTest extends TestCase
{
    use RefreshDatabase;

    private function requestForStudent(string $status = 'completed'): DocumentRequest
    {
        Role::findOrCreate('student');
        $student = User::factory()->create();
        $student->assignRole('student');
        $this->actingAs($student);
        $type = DocumentType::create(['name' => 'Transcript', 'category' => 'academic', 'weight' => 4]);

        return DocumentRequest::create([
            'request_id' => 'REQ-FEEDBACK', 'user_id' => $student->id, 'document_type_id' => $type->id,
            'purpose' => 'Employment', 'copies' => 1, 'urgency' => 'regular', 'student_category' => 'regular',
            'priority_score' => 8, 'status' => $status,
        ]);
    }

    public function test_student_can_review_completed_request_only_once(): void
    {
        $request = $this->requestForStudent();
        $this->get(route('student.dashboard'))->assertOk()->assertDontSee('data-request-feedback=', false);
        $this->get(route('student.requests.show', $request))->assertOk()->assertSee('data-request-feedback="'.$request->id.'"', false);
        $this->post(route('student.requests.feedback', $request), ['rating' => 5, 'comment' => '<script>unsafe</script>'])->assertRedirect(route('student.requests.show', $request));
        $this->post(route('student.requests.feedback', $request), ['rating' => 1])->assertRedirect();
        $this->assertDatabaseCount('document_request_feedback', 1);
        $this->assertDatabaseHas('document_request_feedback', ['rating' => 5, 'user_id' => $request->user_id]);
        $this->get(route('student.dashboard'))->assertOk()->assertDontSee('data-request-feedback=', false);
        $this->get(route('student.requests.show', $request))->assertOk()->assertSee('Overall rating: 5/5');
    }

    public function test_rating_and_comment_validation(): void
    {
        $request = $this->requestForStudent();
        foreach ([null, 0, 6, 'bad', 1.5] as $rating) {
            $this->post(route('student.requests.feedback', $request), ['rating' => $rating])
                ->assertSessionHasErrors('rating', null, 'requestFeedback');
        }
        $this->post(route('student.requests.feedback', $request), ['rating' => 3, 'comment' => str_repeat('a', 2001)])
            ->assertSessionHasErrors('comment', null, 'requestFeedback');
        $this->assertDatabaseCount('document_request_feedback', 0);
        $this->post(route('student.requests.feedback', $request), ['rating' => 3])->assertRedirect();
        $this->assertDatabaseHas('document_request_feedback', ['rating' => 3, 'comment' => null]);
    }

    public function test_unreceived_and_other_students_requests_cannot_be_reviewed(): void
    {
        $request = $this->requestForStudent('ready_for_release');
        $this->get(route('student.requests.show', $request))->assertOk()->assertDontSee('data-request-feedback=', false);
        $this->post(route('student.requests.feedback', $request), ['rating' => 5])->assertForbidden();
        $other = User::factory()->create();
        $other->assignRole('student');
        $this->actingAs($other)->post(route('student.requests.feedback', $request), ['rating' => 5])->assertNotFound();
        Role::findOrCreate('registrar');
        $other->syncRoles('registrar');
        $this->post(route('student.requests.feedback', $request), ['rating' => 5])->assertForbidden();
        $this->assertDatabaseCount('document_request_feedback', 0);
    }
}

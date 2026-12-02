<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RequestFeedbackController extends Controller
{
    public function __invoke(Request $request, int $id)
    {
        // Resolve ownership before validation so other students cannot probe a request.
        $documentRequest = $request->user()->documentRequests()->findOrFail($id);
        abort_unless($documentRequest->status === 'completed', 403);
        $data = $request->validateWithBag('requestFeedback', [
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:2000'],
        ]);

        DB::transaction(function () use ($request, $id, $data) {
            $documentRequest = $request->user()->documentRequests()->lockForUpdate()->findOrFail($id);
            abort_unless($documentRequest->status === 'completed', 403);
            $documentRequest->feedback()->firstOrCreate([], $data + ['user_id' => $request->user()->id]);
        });

        return redirect()->route('student.requests.show', $id)->with('success', 'Thank you for your feedback!');
    }
}

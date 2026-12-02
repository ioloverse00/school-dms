@if($feedbackRequest)
<section class="mt-4 p-4 rounded-lg border" aria-label="Request feedback">
    <p>Received your {{ $feedbackRequest->documentType->name }}? Tell us about your experience.</p>
    <button type="button" class="btn btn-primary" data-feedback-open>Rate your experience</button>
</section>
<dialog class="portal-confirm-dialog request-feedback-dialog" data-request-feedback="{{ $feedbackRequest->id }}" data-feedback-errors="{{ $errors->requestFeedback->any() ? '1' : '0' }}" aria-labelledby="request-feedback-title">
    <form method="POST" action="{{ route('student.requests.feedback', $feedbackRequest->id) }}" class="modal-content">
        @csrf
        <div class="modal-header"><h2 id="request-feedback-title" class="modal-title">How was your experience?</h2></div>
        <div class="modal-body">
            <p>Rate your overall experience with the registrar and School DMS for request {{ $feedbackRequest->request_id }}.</p>
            <fieldset>
                <legend class="text-sm">Overall rating (required)</legend>
                <div class="request-feedback-stars">
                    @foreach(range(1, 5) as $rating)
                    <label><input type="radio" name="rating" value="{{ $rating }}" @checked((int) old('rating') === $rating) required><span aria-hidden="true">★</span><span class="text-sm">{{ $rating }}</span><span class="sr-only"> out of 5 stars</span></label>
                    @endforeach
                </div>
            </fieldset>
            @error('rating', 'requestFeedback')<p role="alert" class="text-danger">{{ $message }}</p>@enderror
            <label for="request-feedback-comment">Comments (optional)</label>
            <textarea id="request-feedback-comment" name="comment" maxlength="2000" rows="3" class="form-control">{{ old('comment') }}</textarea>
            @error('comment', 'requestFeedback')<p role="alert" class="text-danger">{{ $message }}</p>@enderror
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-outline-secondary" data-feedback-close>Not now</button>
            <button type="submit" class="btn btn-primary">Submit feedback</button>
        </div>
    </form>
</dialog>
@endif

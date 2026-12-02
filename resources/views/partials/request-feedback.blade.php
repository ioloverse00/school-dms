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
            <p class="request-feedback-description">Rate your overall experience with the registrar and School DMS for your latest request<br><span class="request-feedback-request-id">{{ $feedbackRequest->request_id }}.</span></p>
            <fieldset>
                <legend class="text-sm">Overall rating (required)</legend>
                <div class="request-feedback-stars">
                    @foreach(range(1, 5) as $rating)
                    <label class="request-feedback-star">
                        <input type="radio" name="rating" value="{{ $rating }}" aria-label="{{ $rating }} out of 5 stars" @checked((int) old('rating') === $rating) required>
                        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="m12 3 2.78 5.63L21 9.54l-4.5 4.38 1.06 6.19L12 17.19l-5.56 2.92 1.06-6.19L3 9.54l6.22-.91Z"/></svg>
                    </label>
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

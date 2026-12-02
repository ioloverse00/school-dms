@extends('layouts.dashboard')
@section('content')
@include('partials.request-details', ['staffPrefix' => null])
@include('partials.request-feedback', ['feedbackRequest' => $documentRequest->status === 'completed' && !$documentRequest->feedback ? $documentRequest : null])
@if($documentRequest->feedback)
<p class="mt-4">Thank you for your feedback! Overall rating: {{ $documentRequest->feedback->rating }}/5.</p>
@endif
@endsection

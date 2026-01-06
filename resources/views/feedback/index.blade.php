<h2>All Feedback</h2>

@forelse($feedbacks as $feedback)
    <p><strong>{{ $feedback['name'] }}</strong></p>
    <p>{{ $feedback['message'] }}</p>
    <hr>
@empty
    <p>No feedback found</p>
@endforelse

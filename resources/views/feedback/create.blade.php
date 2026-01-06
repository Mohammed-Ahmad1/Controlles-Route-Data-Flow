<form method="POST" action="{{ route('feedback.store') }}">
    @csrf

    <input type="text" name="name" placeholder="Name">
    <textarea name="message" placeholder="Message"></textarea>

    <button type="submit">Send</button>
</form>

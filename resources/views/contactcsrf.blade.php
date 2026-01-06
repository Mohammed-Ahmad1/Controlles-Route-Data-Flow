<h1>Contact Us</h1>

<form method="POST" action="{{ route('contact.store') }}">
    @csrf

    <div>
        <label>Name</label>
        <input type="text" name="name">
    </div>

    <div>
        <label>Email</label>
        <input type="email" name="email">
    </div>

    <div>
        <label>Message</label>
        <textarea name="message"></textarea>
    </div>

    <button type="submit">Send</button>
</form>

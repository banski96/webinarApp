<h1>Create Webinar</h1>

<form method="POST" action="{{ route('webinars.store') }}">
    @csrf

    <input type="text" name="name" placeholder="Name">
    <textarea name="description" placeholder="Description"></textarea>

    <input type="datetime-local" name="start_time">
    <input type="datetime-local" name="end_time">

    <button type="submit">Save</button>
</form>
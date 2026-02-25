<h1>Edit webinar</h1>

<form method="POST" action="{{ route('webinars.update', $webinar)}}">
    @csrf
    @method('PUT')
    <input type="text" name="name" value="{{ $webinar->name}}">
    <textarea name="description"> {{ $webinar->description }}</textarea>
    <input type="datetime-local"
        name="start_time"
        value="{{ \Carbon\Carbon::parse($webinar->event->start_time)->format('Y-m-d\TH:i') }}">

    <input type="datetime-local"
        name="end_time"
        value="{{ \Carbon\Carbon::parse($webinar->event->end_time)->format('Y-m-d\TH:i') }}">

    <button type="submit">Update</button>
</form>
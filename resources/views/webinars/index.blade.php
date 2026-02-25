<h1>Webinar</h1>

<a href="{{ route('webinars.create')}}">Create Webinar</a>

@foreach($webinars as $webinar)
    <hr>
    <h3>{{ $webinar->name }}</h3>
    <p>{{ $webinar->description }}</p>
    <p>Start: {{ $webinar->event->start_time ?? 'Not set'}}</p>
    <p>End: {{ $webinar->event->end_time ?? 'Not set' }}</p>

    <a href="{{ route('webinars.edit', $webinar) }}">Edit</a>
    <form method="POST" action="{{ route('webinars.destroy', $webinar) }}">
        @csrf
        @method('DELETE')
        <button type="submit">Delete</button>
    </form>
@endforeach
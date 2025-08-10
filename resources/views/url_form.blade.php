<!DOCTYPE html>
<html>
<head>
    <title>URL Shortener</title>
</head>
<body>
    <h1>Shorten a URL</h1>
    @if(session('short_url'))
        <p>Short URL: <a href="{{ session('short_url') }}">{{ session('short_url') }}</a></p>
    @endif
    <form action="{{ route('urls.store') }}" method="POST">
        @csrf
        <input type="text" name="original_url" placeholder="Enter your URL">
        <button type="submit">Shorten</button>
    </form>
</body>
</html>

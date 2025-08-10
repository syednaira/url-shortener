<!DOCTYPE html>
<html>
<head>
    <title>URL Shortener</title>
</head>
<body>
    <h1>URL Shortener</h1>
    <form method="POST" action="{{ route('shorten') }}">
        @csrf
        <input type="url" name="original_url" placeholder="Enter your URL" required>
        <button type="submit">Shorten</button>
    </form>

    @if(session('short_url'))
        <p>Short URL: <a href="{{ session('short_url') }}">{{ session('short_url') }}</a></p>
    @endif
</body>
</html>

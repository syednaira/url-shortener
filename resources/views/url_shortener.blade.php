<!DOCTYPE html>
<html>
<head>
    <title>URL Shortener</title>
</head>
<body>
    <h1>URL Shortener</h1>

    {{-- Show success message --}}
    @if(session('success'))
        <p style="color: green;">
            {!! session('success') !!}
        </p>
    @endif

    {{-- Show errors --}}
    @if($errors->any())
        <ul style="color: red;">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('shorten') }}">
        @csrf
        <label for="original_url">Enter your URL here:</label>
        <input type="text" name="original_url" id="original_url" placeholder="https://example.com">
        <button type="submit">Shorten</button>
    </form>
</body>
</html>

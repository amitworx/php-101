@props(['title'])
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width">
    <title>{{ $title }} - Tea time</title>
</head>
<body>
    <h1>{{ $title }}</h1>
    @if (session('status'))
        <p role="status">{{ session('status') }}</p>
    @endif
    {{ $slot }}
</body>
</html>

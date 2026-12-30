<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>YodBot</title>
    <link rel="stylesheet" href="{{ asset('css/yodabot.css') }}?v={{ filemtime(public_path('css/yodabot.css')) }}">
</head>
<body class="kb-landing">
    <span class="kb-brand"><i>Y</i>YodBot</span>
    <a class="kb-btn is-primary" href="{{ url('/admin') }}">Open the admin panel</a>
</body>
</html>

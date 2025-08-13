<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <title>Language Test</title>
</head>
<body>

    <h1>{{ __('messages.welcome') }}</h1>
    <p>{{ __('messages.contact') }}</p>

    <a href="{{ route('lang.switch', 'en') }}">English</a> |
    <a href="{{ route('lang.switch', 'hi') }}">हिन्दी</a>

</body>
</html>

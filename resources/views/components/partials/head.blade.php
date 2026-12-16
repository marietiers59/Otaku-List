<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>OtakuList</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    {{-- @vite charge le CSS (Tailwind) et le JS (Alpine.js, FontAwesome) compilés par Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

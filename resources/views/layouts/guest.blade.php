<!DOCTYPE html>
<html lang="en" data-gg-theme="midnight">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }}</title>
    <link rel="icon" type="image/png" sizes="64x64" href="{{ asset('images/glygold_favicon_64.png') }}">
    <link rel="icon" type="image/png" sizes="256x256" href="{{ asset('images/glygold_favicon_256.png') }}">
    <link rel="apple-touch-icon" sizes="256x256" href="{{ asset('images/glygold_favicon_256.png') }}">
    @vite(["resources/css/app.css","resources/js/app.js","resources/js/gg-theme.js"])
</head>
<body class="bg-gg-bg text-gg-text">

@include('components.gg.background')

<div class="gg-auth-wrapper">
    <div class="gg-auth-card">
        <div class="mb-6 flex items-center justify-center gap-2">
            <img src="{{ asset('images/glygold_favicon_64.png') }}" alt="GlyGold" class="h-8 w-8 rounded-lg object-cover" style="height:32px;width:32px;">
            <span class="text-base font-semibold text-white">GlyGold</span>
        </div>
        {{ $slot }}
    </div>
</div>

</body>
</html>

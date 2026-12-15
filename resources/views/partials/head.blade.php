<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="description" content="linkUp is a small social network for keeping up with the people you actually know.">
<meta name="theme-color" content="#18233A">

<title>{{ isset($title) && $title ? $title.' · ' : '' }}{{ config('app.name', 'linkUp') }}</title>

<link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">

@vite(['resources/css/app.css', 'resources/js/app.js'])

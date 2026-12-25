<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Autentikasi — RAIKA Human Institute')</title>
  @include('components.tailwind-config')
  @stack('head')
</head>
<body class="bg-surface text-on-surface font-body antialiased">
  @yield('content')
  @stack('scripts')
</body>
</html>

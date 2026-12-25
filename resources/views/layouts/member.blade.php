<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Portal Member — RAIKA Human Institute')</title>
  @include('components.tailwind-config')
  @stack('head')
</head>
<body class="bg-surface text-on-surface font-body antialiased">
  <div class="min-h-screen flex flex-col lg:flex-row">
    @include('components.sidebar-member')

    <div class="flex-1 flex flex-col min-w-0">
      @yield('topbar')
      @include('components.flash-messages')
      @yield('content')
    </div>
  </div>
  @stack('scripts')
</body>
</html>

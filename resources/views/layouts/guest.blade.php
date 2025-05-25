<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <meta name="robots" content="no index,no follow">
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ __('Admin Panel') }} - @yield('title', __('Home'))</title>
    <link rel="stylesheet" href="{{ asset('assets/css/styles.css') }}" >
    {{-- @vite(['resources/css/app.css']) --}}
    
    @stack('css') 
</head>
<body class="bg-zinc-800">
    
    @yield('content')

  <script src="{{asset('assets/js/jquery-3.7.1.min.js')}}"></script>
  <script src="{{asset('assets/js/scripts.js')}}"></script>
  @stack('js')
</body>
</html>

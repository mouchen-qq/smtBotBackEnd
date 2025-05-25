<!DOCTYPE html>
<html lang="ar" dir="rtl" data-nav-layout="vertical" class="light" data-header-styles="light" data-menu-styles="dark" data-width="fullwidth"><head>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
      <meta name="robots" content="no index,no follow">
    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ __('Admin Panel') }} - @yield('title', __('Home'))</title>

    <link href="https://cdn.jsdelivr.net/npm/remixicon@2.5.0/fonts/remixicon.css" rel="stylesheet">
    <link href="https://spruko.com/demo/tailwind/xintra/dist/assets/libs/flatpickr/flatpickr.min.css" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/styles.css') }}" >
    {{-- @vite(['resources/css/app.css']) --}}
    
    @stack('css') 
</head>
<body class="bg-zinc-50">
    <div class="page">
        @include('layouts.partials.header')
        @include('layouts.partials.aside')
        

        @yield('content')
        

        @include('layouts.partials.footer')
    </div>

  <script src="{{asset('assets/js/jquery-3.7.1.min.js')}}"></script>
  <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
  <script src="https://spruko.com/demo/tailwind/xintra/dist/assets/libs/@popperjs/core/umd/popper.min.js"></script>
  <script src="https://spruko.com/demo/tailwind/xintra/dist/assets/js/defaultmenu.min.js"></script>
  <script src="https://spruko.com/demo/tailwind/xintra/dist/assets/libs/preline/preline.js"></script>
  <script src="https://spruko.com/demo/tailwind/xintra/dist/assets/libs/flatpickr/flatpickr.min.js"></script>
  <script src="{{asset('assets/js/scripts.js')}}"></script>
  @stack('js')
</body>
</html>

<!doctype html>
<html lang="id">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="color-scheme" content="light" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>@yield('title', 'Manajemen Komunitas Olahraga')</title>

  @vite(['resources/css/app.css', 'resources/js/app.js'])
  <link href="{{ asset('assets/css/style.css') }}" rel="stylesheet" />
</head>

<body class="bg-[#F8F9F4] lg:bg-[#111827] flex justify-center min-h-dvh">

  <!-- Container utama: Penuh di Ponsel & Tablet, dibatasi max-w-4xl di Desktop -->
  <div
    class="w-full lg:max-w-4xl min-h-dvh bg-[#F8F9F4] flex flex-col justify-between relative overflow-x-clip lg:shadow-2xl font-sans">

    @yield('content')

  </div>

  @stack('scripts')
</body>

</html>
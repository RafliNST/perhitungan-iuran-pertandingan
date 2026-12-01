<head>
    <!-- Wajib ada di <head> -->
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite('resources/css/app.css')
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
</head>

<body>
    @yield('content')

    <script>
        async function apiRequest(url, method = 'POST', payload = null) {
      const res = await fetch(url, {
        method: method,
        headers: {
          'Accept': 'application/json',
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
          'X-Requested-With': 'XMLHttpRequest',
        },
        credentials: 'same-origin', // Wajib agar cookie session ikut terkirim
        body: payload ? JSON.stringify(payload) : null,
      });

      const data = await res.json().catch(() => ({}));

      if (!res.ok) {
        // Lempar pesan validasi dari Laravel (422) atau pesan error lainnya
        throw data;
      }

      return data;
    }
    </script>
    @stack('scripts')
</body>
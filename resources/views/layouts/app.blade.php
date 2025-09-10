<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Traffic Ticket System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body>

    <!-- Header -->
    @include('layouts.header')
    <!-- Sidebar -->
    @include('layouts.sidebar')

    <script>
      document.addEventListener('DOMContentLoaded', function() {
        const menuBtn = document.getElementById('menu-btn');
        const sidebar = document.getElementById('sidebar');
        if (menuBtn && sidebar) {
          menuBtn.addEventListener('click', function() {
            sidebar.classList.toggle('-translate-x-full');
          });
        }
      });
    </script>

  <div class="container min-h-screen flex flex-col">
  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif
  @if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
  @endif

  {{-- <div class="mb-3 text-end">
    @auth
      @if(auth()->user()->role === 'admin' || auth()->user()->role === 'admin_staff')
        <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-outline-primary me-2">Admin Dashboard</a>
      @endif`
      <form action="{{ route('logout') }}" method="POST" class="d-inline">
        @csrf
        <button class="btn btn-sm btn-outline-secondary">Logout</button>
      </form>
    @else
      <a href="{{ route('login') }}" class="btn btn-sm btn-primary">Login</a>
    @endauth
  </div> --}}

      @yield('content')
    </main>
    <!-- Footer -->
    <footer class="bg-light py-3 border-top w-full mt-auto">
      <div class="text-center lg:ml-64">
        <small class="text-muted">© {{ date('Y') }} Omni System Solutions Inc. All rights reserved.</small>
      </div>
    </footer>
</body>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Toggle user dropdown menu
        document.getElementById('userMenuButton').addEventListener('click', function() {
            const menu = document.getElementById('userMenu');
            menu.classList.toggle('hidden');
        });

        // Close dropdown when clicking outside
        window.addEventListener('click', function(e) {
            const menu = document.getElementById('userMenu');
            const button = document.getElementById('userMenuButton');
            if (!button.contains(e.target) && !menu.contains(e.target)) {
                menu.classList.add('hidden');
            }
        });
    </script>
    @stack('scripts')
</body>
</html>

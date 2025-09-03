<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Traffic Ticket System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light mb-4">
  <div class="container">
    <a class="navbar-brand" href="{{ route('tickets.index') }}">Traffic Tickets</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="{{ route('tickets.index') }}">Tickets</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('tickets.create') }}">Issue Ticket</a></li>
        @auth
          @if(auth()->user()->role === 'admin' || auth()->user()->role === 'admin_staff')
            <li class="nav-item"><a class="nav-link" href="{{ route('users.index') }}">Users</a></li>
          @endif
        @endauth
      </ul>
    </div>
  </div>
</nav>

  <div class="container">
  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif
  @if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
  @endif

  <div class="mb-3 text-end">
    @auth
      @if(auth()->user()->role === 'admin' || auth()->user()->role === 'admin_staff')
        <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-outline-primary me-2">Admin Dashboard</a>
      @endif
      <form action="{{ route('logout') }}" method="POST" class="d-inline">
        @csrf
        <button class="btn btn-sm btn-outline-secondary">Logout</button>
      </form>
    @else
      <a href="{{ route('login') }}" class="btn btn-sm btn-primary">Login</a>
    @endauth
  </div>

  @yield('content')
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

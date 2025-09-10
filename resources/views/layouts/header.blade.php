<header class="fixed top-0 left-0 w-full h-16 z-50 bg-white shadow flex items-center justify-between px-4">
      <!-- Sidebar Toggle -->
      <button id="menu-btn" class="lg:hidden p-2 rounded hover:bg-gray-200">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none"
            viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M4 6h16M4 12h16M4 18h16"/>9
        </svg>
      </button>

    @if (auth()->user()->role === 'admin')
    <a href="{{ route('dashboard') }}">
        <img src="{{ asset('images/main-logo.png') }}" 
            alt="Main Logo" 
            class="max-h-17 w-auto mt-2" 
            style="max-width: 270px;">
    </a>
    @else
        <img src="{{ asset('images/main-logo.png') }}" 
            alt="Main Logo" 
            class="max-h-17 w-auto mt-2" 
            style="max-width: 270px;">
    @endif

      <!-- User Avatar -->
      @auth
      <div class="relative">
        <button id="userMenuButton" class="flex items-center focus:outline-none">
          <img class="h-10 w-10 rounded-full border"
              src="{{ asset('images/user-avatar.png') }}" alt="User Avatar">
        </button>
        <div id="userMenu"
            class="hidden absolute right-0 mt-2 w-40 bg-white rounded-lg shadow-lg py-2">
          <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Profile</a>
          <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit"
                    class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-100">
              Logout
            </button>
          </form>
        </div>
      </div>
      @endauth
  </header>
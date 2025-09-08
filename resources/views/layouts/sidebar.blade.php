<aside id="sidebar"
    @if (auth()->user()->role === 'admin')
    class="fixed top-0 left-0 w-64 h-full transform -translate-x-full lg:translate-x-0 
          transition-transform duration-200 ease-in-out z-30 pt-14
          bg-gradient-to-b from-blue-400 to-blue-700 text-white shadow-xl">
    <nav class="mt-4">
      <ul class="space-y-2 px-4">
        <li>
          <a href="{{ route('dashboard') }}"
            class="flex items-center px-3 py-2 rounded-xl transition {{ request()->routeIs('dashboard') ? 'bg-gradient-to-r from-white/30 to-yellow-300/30 backdrop-blur-md border border-white/20 shadow-md' : 'hover:bg-gradient-to-r hover:from-white/20 hover:to-yellow-200/20 hover:backdrop-blur-sm hover:border hover:border-white/10' }}">
            <img src="{{ asset('images/dashboard-icon.svg') }}" alt="Dashboard"  class="w-6 h-6 mr-3 {{ request()->routeIs('dashboard') ? 'drop-shadow-[0_0_8px_rgba(255,255,255,0.8)]' : '' }}" style="filter: brightness(0) invert(1);" />
            Dashboard
          </a>
        </li>
        <li>
          <a href="{{ route('tickets.index') }}"
            class="flex items-center px-3 py-2 rounded-xl transition {{ request()->routeIs('tickets.index') ? 'bg-gradient-to-r from-white/30 to-yellow-300/30 backdrop-blur-md border border-white/20 shadow-md' : 'hover:bg-gradient-to-r hover:from-white/20 hover:to-yellow-200/20 hover:backdrop-blur-sm hover:border hover:border-white/10' }}">
            <img src="{{ asset('images/tickets-icon.svg') }}" alt="Tickets" class="w-6 h-6 mr-3 {{ request()->routeIs('tickets.index') ? 'drop-shadow-[0_0_8px_rgba(255,255,255,0.8)]' : '' }}" style="filter: brightness(0) invert(1);" />
            Tickets
          </a>
        </li>
        <li>
          <a href="{{ route('violations.index') }}"
            class="flex items-center px-3 py-2 rounded-xl transition {{ request()->routeIs('violations.index') ? 'bg-gradient-to-r from-white/30 to-yellow-300/30 backdrop-blur-md border border-white/20 shadow-md' : 'hover:bg-gradient-to-r hover:from-white/20 hover:to-yellow-200/20 hover:backdrop-blur-sm hover:border hover:border-white/10' }}">
            <img src="{{ asset('images/violations-icon.svg') }}" alt="Violations" class="w-6 h-6 mr-3 {{ request()->routeIs('violations.index') ? 'drop-shadow-[0_0_8px_rgba(255,255,255,0.8)]' : '' }}" style="filter: brightness(0) invert(1);" />
            Violations
          </a>
        </li>
        <li>
          <a href="{{ route('users.index') }}"
            class="flex items-center px-3 py-2 rounded-xl transition {{ request()->routeIs('users.index') ? 'bg-gradient-to-r from-white/30 to-yellow-300/30 backdrop-blur-md border border-white/20 shadow-md' : 'hover:bg-gradient-to-r hover:from-white/20 hover:to-yellow-200/20 hover:backdrop-blur-sm hover:border hover:border-white/10' }}">
            <img src="{{ asset('images/group-users-icon.svg') }}" alt="Users" class="w-6 h-6 mr-3 {{ request()->routeIs('users.index') ? 'drop-shadow-[0_0_8px_rgba(255,255,255,0.8)]' : '' }}" style="filter: brightness(0) invert(1);" />
            Users
          </a>
        </li>
        <li>
          <a href="{{ route('payments.history') }}"
            class="flex items-center px-3 py-2 rounded-xl transition {{ request()->routeIs('payments.history') ? 'bg-gradient-to-r from-white/30 to-yellow-300/30 backdrop-blur-md border border-white/20 shadow-md' : 'hover:bg-gradient-to-r hover:from-white/20 hover:to-yellow-200/20 hover:backdrop-blur-sm hover:border hover:border-white/10' }}">
            <img src="{{ asset('images/payments-icon.svg') }}" alt="Payments" class="w-6 h-6 mr-3 {{ request()->routeIs('payments.history') ? 'drop-shadow-[0_0_8px_rgba(255,255,255,0.8)]' : '' }}" style="filter: brightness(0) invert(1);" />
            Payments History
          </a>
        </li>
      </ul>
    </nav>
    @endif
</aside>

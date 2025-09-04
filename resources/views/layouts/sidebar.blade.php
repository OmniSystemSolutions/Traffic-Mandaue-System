
<aside id="sidebar"
  class="fixed top-0 left-0 w-64 h-full transform -translate-x-full lg:translate-x-0 
         transition-transform duration-200 ease-in-out z-30 pt-14
         bg-gradient-to-b from-blue-400 to-blue-700 text-white shadow-xl">
  <nav class="mt-4">
    <ul class="space-y-2 px-4">
      <li>
        <a href="{{ route('dashboard') }}" 
           class="flex items-center px-3 py-2 rounded-xl 
                  bg-gradient-to-r from-white/30 to-yellow-300/30 
                  backdrop-blur-md border border-white/20 shadow-md">
          <img src="{{ asset('images/data-report.png') }}" alt="Dashboard"  class="w-5 h-5 mr-3 filter invert brightness-0" />
          Dashboard
        </a>
      </li>
      <li>
        <a href="{{ route('tickets.index') }}" 
           class="flex items-center px-3 py-2 rounded-xl hover:bg-gradient-to-r 
                  hover:from-white/20 hover:to-yellow-200/20 
                  hover:backdrop-blur-sm hover:border hover:border-white/10 transition">
          <img src="{{ asset('images/traffic-offense.png') }}" alt="Tickets" class="w-5 h-5 mr-3 filter invert brightness-0" />
          Tickets
        </a>
      </li>
      <li>
        <a href="{{ route('violations.index') }}" 
           class="flex items-center px-3 py-2 rounded-xl hover:bg-gradient-to-r 
                  hover:from-white/20 hover:to-yellow-200/20 
                  hover:backdrop-blur-sm hover:border hover:border-white/10 transition">
          <svg xmlns="http://www.w3.org/2000/svg" 
               class="w-5 h-5 mr-3 text-yellow-200" 
               fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M12 9v2m0 4h.01m-6.938 4h13.856C18.403 19 19 18.403 19 17.732V6.268C19 5.597 18.403 5 17.732 5H6.268C5.597 5 5 5.597 5 6.268v11.464C5 18.403 5.597 19 6.268 19z" />
          </svg>
          Violations
        </a>
      </li>
      <li>
        <a href="{{ route('users.index') }}" 
           class="flex items-center px-3 py-2 rounded-xl hover:bg-gradient-to-r 
                  hover:from-white/20 hover:to-yellow-200/20 
                  hover:backdrop-blur-sm hover:border hover:border-white/10 transition">
          <img src="{{ asset('images/group.png') }}" alt="Users" class="w-5 h-5 mr-3 filter invert brightness-0" />
          Users
        </a>
      </li>
    </ul>
  </nav>
</aside>

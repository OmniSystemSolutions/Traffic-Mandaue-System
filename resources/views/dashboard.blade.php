@extends('layouts.app')
@section('content')
<script src="https://cdn.tailwindcss.com"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<!-- Main Content -->
<main class="pt-16 lg:ml-64 px-4">
   <div class="p-6 lg:ml-34 pt-20">
      <h1 class="text-3xl font-bold mb-6">Dashboard</h1>
      <!-- Filters Row -->
      <div class="flex flex-col lg:flex-row gap-4 mb-6 items-center">
         <!-- Month Range Selector -->
         <form method="GET" action="{{ route('dashboard.generate') }}" class="flex flex-col lg:flex-row items-center gap-2" onsubmit="saveFiltersToLocalStorage(); cleanFilters()">
            <!-- Date Filters -->
            <label for="from_date" class="text-sm font-medium">From Date:</label>
            <input 
               type="date" 
               id="from_date" 
               name="from_date" 
               value="{{ request('from_date', \Carbon\Carbon::now()->startOfMonth()->format('Y-m-d')) }}" 
               class="border rounded px-2 py-1 focus:ring-2 focus:ring-blue-500"
               >
            <label for="to_date" class="text-sm font-medium">To Date:</label>
            <input 
               type="date" 
               id="to_date" 
               name="to_date" 
               value="{{ request('to_date', \Carbon\Carbon::now()->format('Y-m-d')) }}" 
               class="border rounded px-2 py-1 focus:ring-2 focus:ring-blue-500"
               >
            <!-- Optional Report Type -->
            <label for="report_type" class="text-sm font-medium">Generate for:</label>
            <select id="report_type" name="report_type" class="border rounded px-2 py-1">
               <option value="">None</option>
               <option value="employees" {{ request('report_type') == 'employees' ? 'selected' : '' }}>Enforcers</option>
               <option value="violations" {{ request('report_type') == 'violations' ? 'selected' : '' }}>Violations</option>
            </select>
            <!-- Violations Dropdown -->
            <select id="violations_dropdown" name="violation_id" class="border rounded px-2 py-1 {{ request('report_type') !== 'violations' ? 'hidden' : '' }}">
               <option value="">Select Violation</option>
               @foreach($violations as $violation)
               <option value="{{ $violation->id }}" {{ request('violation_id') == $violation->id ? 'selected' : '' }}>
               {{ $violation->name }}
               </option>
               @endforeach
            </select>
            <!-- Employees Dropdown -->
            <select id="employees_dropdown" name="employee_id" class="border rounded px-2 py-1 {{ request('report_type') !== 'employees' ? 'hidden' : '' }}">
               <option value="">Select Enforcer</option>
               @foreach($employees as $employee)
               <option value="{{ $employee->id }}" {{ request('employee_id') == $employee->id ? 'selected' : '' }}>{{ $employee->name }}</option>
               @endforeach
            </select>
            <!-- Buttons -->
            <button type="submit" class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600">Go</button>
            <button 
               type="button" 
               onclick="resetFilters()" 
               class="bg-gray-300 text-gray-800 px-3 py-1 rounded hover:bg-gray-400"
               >
            Reset
            </button>
         </form>
      </div>
      <!-- Stats Cards -->
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-6">
         @php
         // Default: carry only filter_by/filter_value/search for tickets
         $query = request()->only(['filter_by', 'filter_value', 'search']);
         // Map dashboard filters -> tickets filters
         if (request('report_type') === 'employees' && request('employee_id')) {
         $query['filter_by'] = 'enforcer';
         $query['filter_value'] = request('employee_id');
         } elseif (request('report_type') === 'violations' && request('violation_id')) {
         $query['filter_by'] = 'violation';
         $query['filter_value'] = request('violation_id');
         }
         @endphp
         <!-- Total Tickets -->
         <a href="{{ route('tickets.index', array_merge(['tab' => 'all'], $query)) }}"
            class="block p-6 rounded-xl shadow text-white bg-gradient-to-r from-pink-500 to-red-400 hover:scale-105 transition-transform">
            <h2 class="text-sm font-medium">Total Tickets</h2>
            <p class="text-3xl font-bold mt-2">{{ $totalTickets }}</p>
         </a>
         <!-- Pending Tickets -->
         <a href="{{ route('tickets.index', array_merge(['tab' => 'pending'], $query)) }}"
            class="block p-6 rounded-xl shadow text-white bg-gradient-to-r from-blue-500 to-indigo-400 hover:scale-105 transition-transform">
            <h2 class="text-sm font-medium">Pending Tickets</h2>
            <p class="text-3xl font-bold mt-2">{{ $pendingTickets }}</p>
         </a>
         <!-- Resolved Tickets -->
         <a href="{{ route('tickets.index', array_merge(['tab' => 'resolved'], $query)) }}"
            class="block p-6 rounded-xl shadow text-white bg-gradient-to-r from-green-500 to-emerald-400 hover:scale-105 transition-transform">
            <h2 class="text-sm font-medium">Resolved Tickets</h2>
            <p class="text-3xl font-bold mt-2">{{ $resolvedTickets }}</p>
         </a>
      </div>
      <!-- Charts Row -->
      <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
         <!-- Bar Chart -->
         <div class="bg-white p-6 rounded-xl shadow">
            <h2 class="text-lg font-bold text-gray-700 mb-4">Tickets Overview</h2>
            <canvas id="ticketsBar"></canvas>
         </div>
      </div>
   </div>
</main>
<script>
   const reportType = document.getElementById("report_type");
   const violationsDropdown = document.getElementById("violations_dropdown");
   const employeesDropdown = document.getElementById("employees_dropdown");
   
   // Show/hide dropdowns
   reportType.addEventListener("change", function () {
     violationsDropdown.classList.add("hidden");
     employeesDropdown.classList.add("hidden");
   
     if (this.value === "violations") {
       violationsDropdown.classList.remove("hidden");
     } else if (this.value === "employees") {
       employeesDropdown.classList.remove("hidden");
     }
   });
   
   // Reset button -> set defaults and reload
   function resetFiltersAndSubmit() {
     const now = new Date();
     const firstDay = new Date(now.getFullYear(), now.getMonth(), 1);
   
     document.getElementById('from_date').value = firstDay.toISOString().slice(0, 10);
     document.getElementById('to_date').value = now.toISOString().slice(0, 10);
   
     // Clear dropdowns
     document.getElementById('report_type').value = "";
     violationsDropdown.classList.add("hidden");
     employeesDropdown.classList.add("hidden");
   
     document.querySelector('form').submit();
   }
   
   function cleanFilters() {
     const reportType = document.getElementById('report_type').value;
   
     document.getElementById('violations_dropdown').disabled = (reportType !== 'violations');
     document.getElementById('employees_dropdown').disabled = (reportType !== 'employees');
   }
   
   
   function resetFilters() {
     window.location.href = "{{ route('dashboard.generate') }}";
   }
</script>
<script>
   // Bar Chart
   const barCtx = document.getElementById('ticketsBar').getContext('2d');
   new Chart(barCtx, {
     type: 'bar',
     data: {
       labels: @json($labels),
       datasets: [
         {
           label: 'Total',
           data: @json($allData),
           backgroundColor: 'rgba(59, 130, 246, 0.8)',
           borderRadius: 6
         },
         {
           label: 'Pending',
           data: @json($pendingData),
           backgroundColor: 'rgba(234, 179, 8, 0.8)',
           borderRadius: 6
         },
         {
           label: 'Resolved',
           data: @json($resolvedData),
           backgroundColor: 'rgba(34, 197, 94, 0.8)',
           borderRadius: 6
         }
       ]
     },
     options: {
       responsive: true,
       plugins: { legend: { position: 'top' } },
       scales: { y: { beginAtZero: true } }
     }
   });
</script>
<script>
   function saveFiltersToLocalStorage() {
       const reportType = document.getElementById('report_type').value;
       const violationId = document.getElementById('violations_dropdown').value;
       const employeeId = document.getElementById('employees_dropdown').value;
   
       const filters = {
           report_type: reportType,
           violation_id: violationId,
           employee_id: employeeId
       };
   
       localStorage.setItem('dashboardFilters', JSON.stringify(filters));
   }
   
   }
</script>
@endsection
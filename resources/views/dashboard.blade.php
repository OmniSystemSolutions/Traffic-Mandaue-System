@extends('layouts.app')

@section('content')
<script src="https://cdn.tailwindcss.com"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>


  <!-- Main Content -->
  <main class="pt-16 lg:ml-64 px-4">
     <div class="p-6 lg:ml-34 pt-20">
    <h1 class="text-3xl font-bold mb-6">Dashboard</h1>
    <!-- Month Range Selector -->
    <form method="GET" action="{{ route('dashboard') }}" class="mb-6 flex items-center gap-2">
      <label for="from_month" class="text-sm font-medium">From:</label>
      <input type="month" id="from_month" name="from_month" value="{{ $fromMonth }}" class="border rounded px-2 py-1">
      <label for="to_month" class="text-sm font-medium">To:</label>
      <input type="month" id="to_month" name="to_month" value="{{ $toMonth }}" class="border rounded px-2 py-1">
      <button type="submit" class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600">Go</button>
    </form>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-6">
      <!-- Total Tickets -->
      <a href="{{ route('tickets.index') }}?tab=all" class="block p-6 rounded-xl shadow text-white bg-gradient-to-r from-pink-500 to-red-400 hover:scale-105 transition-transform">
        <h2 class="text-sm font-medium">Total Tickets</h2>
        <p class="text-3xl font-bold mt-2">{{ $totalTickets }}</p>
        <p class="text-xs mt-1">&nbsp;</p>
      </a>

      <!-- Pending Tickets -->
      <a href="{{ route('tickets.index') }}?tab=pending" class="block p-6 rounded-xl shadow text-white bg-gradient-to-r from-blue-500 to-indigo-400 hover:scale-105 transition-transform">
        <h2 class="text-sm font-medium">Pending Tickets</h2>
        <p class="text-3xl font-bold mt-2">{{ $pendingTickets }}</p>
        <p class="text-xs mt-1">&nbsp;</p>
      </a>

      <!-- Resolved Tickets -->
      <a href="{{ route('tickets.index') }}?tab=resolved" class="block p-6 rounded-xl shadow text-white bg-gradient-to-r from-green-500 to-emerald-400 hover:scale-105 transition-transform">
        <h2 class="text-sm font-medium">Resolved</h2>
        <p class="text-3xl font-bold mt-2">{{ $resolvedTickets }}</p>
        <p class="text-xs mt-1">&nbsp;</p>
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
    // Bar Chart with actual data (Total, Pending, Resolved)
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
        plugins: {
          legend: { position: 'top' }
        },
        scales: {
          y: { beginAtZero: true }
        }
      }
    });

    // Doughnut Chart
    const donutCtx = document.getElementById('ticketsDonut').getContext('2d');
    new Chart(donutCtx, {
      type: 'doughnut',
      data: {
        labels: ['Email', 'Web Form', 'Phone'],
        datasets: [{
          data: [40, 35, 25],
          backgroundColor: [
            'rgba(59, 130, 246, 0.8)',  // blue
            'rgba(234, 179, 8, 0.8)',   // yellow
            'rgba(34, 197, 94, 0.8)'    // green
          ],
          borderWidth: 0
        }]
      },
      options: {
        responsive: true,
        plugins: {
          legend: { position: 'bottom' }
        }
      }
    });
</script>
@endsection
@extends('layouts.app')

@section('content')
    <main class="pt-16 lg:ml-64 px-4">
    <div class="p-6 lg:ml-34 pt-20">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-4 gap-2">
        <h1 class="text-2xl font-bold text-gray-800">Tickets</h1>
        <a href="{{ route('tickets.create') }}" class="inline-block px-4 py-2 rounded bg-blue-600 text-white font-semibold shadow hover:bg-blue-700 transition">Issue Ticket</a>
    </div>

    <!-- Tabs -->
    @php $tab = request('tab', 'all'); @endphp
    <div class="mb-4 flex gap-2 border-b">
      <a href="?tab=all" class="px-4 py-2 -mb-px border-b-2 font-semibold text-sm transition {{ $tab == 'all' ? 'border-blue-600 text-blue-600' : 'border-transparent text-gray-500 hover:text-blue-600' }}">All Tickets</a>
      <a href="?tab=pending" class="px-4 py-2 -mb-px border-b-2 font-semibold text-sm transition {{ $tab == 'pending' ? 'border-blue-600 text-blue-600' : 'border-transparent text-gray-500 hover:text-blue-600' }}">Pending</a>
      <a href="?tab=resolved" class="px-4 py-2 -mb-px border-b-2 font-semibold text-sm transition {{ $tab == 'resolved' ? 'border-blue-600 text-blue-600' : 'border-transparent text-gray-500 hover:text-blue-600' }}">Resolved</a>
    </div>

    @php
      $filtered = $tickets;
      if ($tab == 'pending') {
        $filtered = $tickets->filter(fn($t) => ($t->status ?? 'unpaid') === 'pending');
      } elseif ($tab == 'resolved') {
        $filtered = $tickets->filter(fn($t) => ($t->status ?? 'unpaid') === 'paid');
      }
    @endphp

    <div class="overflow-x-auto bg-white rounded-xl shadow">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-3 py-2 text-xs font-semibold text-gray-600 text-left">Ticket #</th>
                    <th class="px-3 py-2 text-xs font-semibold text-gray-600 text-left">Driver</th>
                    <th class="px-3 py-2 text-xs font-semibold text-gray-600 text-left">License No</th>
                    <th class="px-3 py-2 text-xs font-semibold text-gray-600 text-left">Plate</th>
                    <th class="px-3 py-2 text-xs font-semibold text-gray-600 text-left">Issued At</th>
                    <th class="px-3 py-2 text-xs font-semibold text-gray-600 text-left">Status</th>
                    <th class="px-3 py-2 text-xs font-semibold text-gray-600 text-left">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
            @forelse($filtered as $ticket)
                <tr class="hover:bg-gray-50">
                    <td class="px-3 py-2 whitespace-nowrap text-sm font-medium text-gray-900">{{ $ticket->ticket_no }}</td>
                    <td class="px-3 py-2 whitespace-nowrap text-sm">{{ $ticket->driver_name }}</td>
                    <td class="px-3 py-2 whitespace-nowrap text-sm">{{ $ticket->driver_license_no }}</td>
                    <td class="px-3 py-2 whitespace-nowrap text-sm">{{ $ticket->vehicle_plate_no }}</td>
                    <td class="px-3 py-2 whitespace-nowrap text-sm">{{ optional($ticket->issued_at)->format('Y-m-d H:i') }}</td>
                    <td class="px-3 py-2 whitespace-nowrap text-sm">
                        @php $s = $ticket->status ?? 'unpaid'; @endphp
                        @if($s === 'paid')
                            <span class="inline-block px-2 py-1 rounded bg-green-100 text-green-700 text-xs font-semibold">Paid</span>
                        @elseif($s === 'pending')
                            <span class="inline-block px-2 py-1 rounded bg-yellow-100 text-yellow-700 text-xs font-semibold">Pending</span>
                        @else
                            <span class="inline-block px-2 py-1 rounded bg-red-100 text-red-700 text-xs font-semibold">Unpaid</span>
                        @endif
                    </td>
                    <td class="px-3 py-2 whitespace-nowrap text-sm flex flex-col sm:flex-row gap-2">
                        <button class="inline-block px-3 py-1 rounded bg-gray-200 text-gray-700 text-xs font-semibold hover:bg-gray-300 transition" onclick="document.getElementById('detailsModal{{ $ticket->id }}').showModal()">View Details</button>
                        @if(($ticket->status ?? 'unpaid') !== 'paid')
                            <button class="inline-block px-3 py-1 rounded bg-blue-600 text-white text-xs font-semibold hover:bg-blue-700 transition" onclick="document.getElementById('payModal{{ $ticket->id }}').showModal()">Pay</button>
                        @else
                            <button class="inline-block px-3 py-1 rounded bg-green-100 text-green-700 text-xs font-semibold cursor-not-allowed" disabled>Paid</button>
                        @endif
                        <!-- Details Modal -->
                        <dialog id="detailsModal{{ $ticket->id }}" class="rounded-xl shadow-xl p-0 w-full max-w-md">
                            <div class="p-6">
                                <h3 class="text-lg font-bold mb-4">Ticket Details</h3>
                                <div class="mb-3">
                                    <span class="block text-xs font-semibold text-gray-500">Ticket #</span>
                                    <span class="block text-sm">{{ $ticket->ticket_no }}</span>
                                </div>
                                <div class="mb-3">
                                    <span class="block text-xs font-semibold text-gray-500">Driver Name</span>
                                    <span class="block text-sm">{{ $ticket->driver_name }}</span>
                                </div>
                                <div class="mb-3">
                                    <span class="block text-xs font-semibold text-gray-500">License No</span>
                                    <span class="block text-sm">{{ $ticket->driver_license_no }}</span>
                                </div>
                                <div class="mb-3">
                                    <span class="block text-xs font-semibold text-gray-500">Driver Address</span>
                                    <span class="block text-sm">{{ $ticket->driver_address }}</span>
                                </div>
                                <div class="mb-3">
                                    <span class="block text-xs font-semibold text-gray-500">Vehicle Plate No</span>
                                    <span class="block text-sm">{{ $ticket->vehicle_plate_no }}</span>
                                </div>
                                <div class="mb-3">
                                    <span class="block text-xs font-semibold text-gray-500">Make</span>
                                    <span class="block text-sm">{{ $ticket->make ?? '—' }}</span>
                                </div>
                                <div class="mb-3">
                                    <span class="block text-xs font-semibold text-gray-500">Color</span>
                                    <span class="block text-sm">{{ $ticket->color ?? '—' }}</span>
                                </div>
                                <div class="mb-3">
                                    <span class="block text-xs font-semibold text-gray-500">Registered Owner</span>
                                    <span class="block text-sm">{{ $ticket->registered_owner }}</span>
                                </div>
                                <div class="mb-3">
                                    <span class="block text-xs font-semibold text-gray-500">Registered Address</span>
                                    <span class="block text-sm">{{ $ticket->registered_address }}</span>
                                </div>
                                <div class="mb-3">
                                    <span class="block text-xs font-semibold text-gray-500">Date & Time</span>
                                    <span class="block text-sm">{{ optional($ticket->date_time)->format('Y-m-d H:i') }}</span>
                                </div>
                                <div class="mb-3">
                                    <span class="block text-xs font-semibold text-gray-500">Issued At</span>
                                    <span class="block text-sm">{{ optional($ticket->issued_at)->format('Y-m-d H:i') }}</span>
                                </div>
                                <div class="mb-3">
                                    <span class="block text-xs font-semibold text-gray-500">Status</span>
                                    <span class="block text-sm">{{ ucfirst($ticket->status ?? 'unpaid') }}</span>
                                </div>
                                <div class="flex justify-end gap-2 mt-4">
                                    <button type="button" class="px-4 py-2 rounded bg-gray-200 text-gray-700 font-semibold hover:bg-gray-300 transition" onclick="document.getElementById('detailsModal{{ $ticket->id }}').close()">Close</button>
                                </div>
                            </div>
                        </dialog>
                        <!-- Payment Modal -->
                        <dialog id="payModal{{ $ticket->id }}" class="rounded-xl shadow-xl p-0 w-full max-w-md">
                            <form method="POST" action="{{ route('tickets.markAsPaid', $ticket) }}" class="p-6">
                                @csrf
                                <h3 class="text-lg font-bold mb-4">Record Payment for Ticket</h3>
                                <div class="mb-3">
                                    <label class="block text-sm font-medium mb-1">Amount Paid</label>
                                    <input type="number" step="0.01" name="amount_paid" value="{{ number_format($ticket->totalPenalty(),2,'.','') }}" class="w-full border rounded px-3 py-2" required>
                                </div>
                                <div class="mb-3">
                                    <label class="block text-sm font-medium mb-1">Payment Method</label>
                                    <select name="payment_method" class="w-full border rounded px-3 py-2" required>
                                        <option value="gcash">Gcash</option>
                                        <option value="bank">Bank Payment</option>
                                        <option value="paymaya">PayMaya</option>
                                        <option value="cash">Cash</option>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label class="block text-sm font-medium mb-1">Reference No (optional)</label>
                                    <input type="text" name="reference_no" class="w-full border rounded px-3 py-2">
                                </div>
                                <div class="flex justify-end gap-2 mt-4">
                                    <button type="button" class="px-4 py-2 rounded bg-gray-200 text-gray-700 font-semibold hover:bg-gray-300 transition" onclick="document.getElementById('payModal{{ $ticket->id }}').close()">Cancel</button>
                                    <button type="submit" class="px-4 py-2 rounded bg-blue-600 text-white font-semibold hover:bg-blue-700 transition">Submit Payment</button>
                                </div>
                            </form>
                        </dialog>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="13" class="px-3 py-6 text-center text-gray-500">No tickets found.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $tickets->links() }}
    </div>
    </div>
    </main>
@endsection

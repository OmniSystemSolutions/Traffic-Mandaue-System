@extends('layouts.app')
@section('content')
<main class="pt-16 lg:ml-64 px-4">
   <div class="p-6 lg:ml-34 pt-20">
      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-4 gap-2" style="display">
         <h1 class="text-2xl font-bold text-gray-800">Tickets</h1>
         <a href="{{ route('tickets.create') }}" class="inline-block px-4 py-2 rounded bg-blue-600 text-white font-semibold shadow hover:bg-blue-700 transition" style="display:none">Issue Ticket</a>
      </div>
      <!-- Tabs -->
      @php $tab = request('tab', 'all'); @endphp
      <div class="mb-4 flex gap-2 border-b">
         <!-- ✅ FIX: keep filters when switching tabs -->
         <a href="{{ route('tickets.index', array_merge(request()->except('tab'), ['tab' => 'all'])) }}"
            class="px-4 py-2 -mb-px border-b-2 font-semibold text-sm transition {{ $tab == 'all' ? 'border-blue-600 text-blue-600' : 'border-transparent text-gray-500 hover:text-blue-600' }}">
         All Tickets
         </a>
         <a href="{{ route('tickets.index', array_merge(request()->except('tab'), ['tab' => 'pending'])) }}"
            class="px-4 py-2 -mb-px border-b-2 font-semibold text-sm transition {{ $tab == 'pending' ? 'border-blue-600 text-blue-600' : 'border-transparent text-gray-500 hover:text-blue-600' }}">
         Pending
         </a>
         <a href="{{ route('tickets.index', array_merge(request()->except('tab'), ['tab' => 'resolved'])) }}"
            class="px-4 py-2 -mb-px border-b-2 font-semibold text-sm transition {{ $tab == 'resolved' ? 'border-blue-600 text-blue-600' : 'border-transparent text-gray-500 hover:text-blue-600' }}">
         Resolved
         </a>
      </div>
      <div class="flex flex-col gap-3 mb-4">
         {{-- Row 1: Filters + Export --}}
         <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
            {{-- Filters --}}
            <div class="flex flex-wrap gap-2">
               <form method="GET" action="{{ route('tickets.index') }}" class="flex flex-wrap gap-2">
                  {{-- Keep the current tab --}}
                  <input type="hidden" name="tab" value="{{ $tab }}">
                  {{-- Filter type --}}
                  <select name="filter_by" onchange="this.form.submit()" class="border rounded px-2 py-1">
                     <option value="">Filter by...</option>
                     <option value="enforcer" {{ request('filter_by') === 'enforcer' ? 'selected' : '' }}>Enforcer</option>
                     <option value="driver" {{ request('filter_by') === 'driver' ? 'selected' : '' }}>Driver</option>
                     <option value="violation" {{ request('filter_by') === 'violation' ? 'selected' : '' }}>Violation</option>
                  </select>
                  {{-- Dynamic filter_value --}}
                  @if(request('filter_by') === 'enforcer')
                  <select name="filter_value" onchange="this.form.submit()" class="border rounded px-2 py-1">
                     <option value="">Select Enforcer</option>
                     @foreach($enforcers as $id => $name)
                     <option value="{{ $id }}" {{ request('filter_value') == $id ? 'selected' : '' }}>
                     {{ $name }}
                     </option>
                     @endforeach
                  </select>
                  @elseif(request('filter_by') === 'driver')
                  <select name="filter_value" onchange="this.form.submit()" class="border rounded px-2 py-1">
                     <option value="">Select Driver</option>
                     @foreach($drivers as $id => $name)
                     <option value="{{ $id }}" {{ request('filter_value') == $id ? 'selected' : '' }}>
                     {{ $name }}
                     </option>
                     @endforeach
                  </select>
                  @elseif(request('filter_by') === 'violation')
                  <select name="filter_value" onchange="this.form.submit()" class="border rounded px-2 py-1">
                     <option value="">Select Violation</option>
                     @foreach($violations as $id => $name)
                     <option value="{{ $id }}" {{ request('filter_value') == $id ? 'selected' : '' }}>
                     {{ $name }}
                     </option>
                     @endforeach
                  </select>
                  @endif
               </form>
            </div>
            {{-- Export buttons --}}
            <div class="flex gap-2">
               <button onclick="exportTableToExcel('ticketsTable')" class="px-4 py-2 rounded bg-green-600 text-white font-semibold shadow hover:bg-green-700 transition">
               Export to Excel
               </button>
               <button onclick="exportTableToPDF('ticketsTable')" class="px-4 py-2 rounded bg-red-600 text-white font-semibold shadow hover:bg-red-700 transition">
               Export to PDF
               </button>
            </div>
         </div>
         {{-- Row 2: Search --}}
         <div>
            <input type="text" 
               name="search" 
               id="tableSearch" 
               value="{{ request('search') }}" 
               placeholder="Search tickets..." 
               class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
         </div>
      </div>
   </div>
   <div class="overflow-x-auto bg-white rounded-xl shadow">
      <table class="min-w-full divide-y divide-gray-200" id="ticketsTable">
         <thead class="bg-gray-50">
            <tr>
               <th class="px-3 py-2 text-xs font-semibold text-gray-600 text-left cursor-pointer" onclick="sortTable('ticketsTable',0)">
                  Ticket # 
                  <svg class="inline w-3 h-3 ml-1 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                     <path d="M19 9l-7 7-7-7"/>
                  </svg>
               </th>
               <th class="px-3 py-2 text-xs font-semibold text-gray-600 text-left cursor-pointer" onclick="sortTable('ticketsTable',5)">
                  Enforcer Name 
                  <svg class="inline w-3 h-3 ml-1 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                     <path d="M19 9l-7 7-7-7"/>
                  </svg>
               </th>
               <th class="px-3 py-2 text-xs font-semibold text-gray-600 text-left cursor-pointer" onclick="sortTable('ticketsTable',1)">
                  Driver Name
                  <svg class="inline w-3 h-3 ml-1 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                     <path d="M19 9l-7 7-7-7"/>
                  </svg>
               </th>
               <th class="px-3 py-2 text-xs font-semibold text-gray-600 text-left cursor-pointer" onclick="sortTable('ticketsTable',2)">
                  Driver License No 
                  <svg class="inline w-3 h-3 ml-1 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                     <path d="M19 9l-7 7-7-7"/>
                  </svg>
               </th>
               <th class="px-3 py-2 text-xs font-semibold text-gray-600 text-left cursor-pointer" onclick="sortTable('ticketsTable',3)">
                  Plate 
                  <svg class="inline w-3 h-3 ml-1 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                     <path d="M19 9l-7 7-7-7"/>
                  </svg>
               </th>
               <th class="px-3 py-2 text-xs font-semibold text-gray-600 text-left cursor-pointer" onclick="sortTable('ticketsTable',4)">
                  Issued At 
                  <svg class="inline w-3 h-3 ml-1 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                     <path d="M19 9l-7 7-7-7"/>
                  </svg>
               </th>
               <th class="px-3 py-2 text-xs font-semibold text-gray-600 text-left cursor-pointer" onclick="sortTable('ticketsTable',5)">
                  Status 
                  <svg class="inline w-3 h-3 ml-1 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                     <path d="M19 9l-7 7-7-7"/>
                  </svg>
               </th>
               <th class="px-3 py-2 text-xs font-semibold text-gray-600 text-left">Action</th>
            </tr>
         </thead>
         <tbody class="divide-y divide-gray-100">
            @forelse($tickets as $ticket)
            <tr class="hover:bg-gray-50">
               <td class="px-3 py-2 whitespace-nowrap text-sm font-medium text-gray-900">{{ $ticket->ticket_no }}</td>
               <td>{{ $ticket->user->name ?? 'N/A' }}</td>
               <!-- ✅ Show user -->
               <td class="px-3 py-2 whitespace-nowrap text-sm">{{ $ticket->driver->driver_name ?? 'N/A' }}</td>
               <td class="px-3 py-2 whitespace-nowrap text-sm">{{ $ticket->driver->driver_license_no ?? 'N/A' }}</td>
               <td class="px-3 py-2 whitespace-nowrap text-sm">{{ $ticket->vehicle_plate_no }}</td>
               <td class="px-3 py-2 whitespace-nowrap text-sm">{{ optional($ticket->issued_at)->format('Y-m-d H:i') }}</td>
               <td class="px-3 py-2 whitespace-nowrap text-sm">
                  @php $s = $ticket->status ?? 'unpaid'; @endphp
                  @if($s === 'paid')
                  <span class="inline-block px-2 py-1 rounded bg-green-100 text-green-700 text-xs font-semibold">Paid</span>
                  @elseif($s === 'pending')
                  <span class="inline-block px-2 py-1 rounded bg-yellow-100 text-yellow-700 text-xs font-semibold">Pending</span>
                  @elseif($s === 'resolved')
                  <span class="inline-block px-2 py-1 rounded bg-blue-100 text-blue-700 text-xs font-semibold">Resolved</span>
                  @else
                  <span class="inline-block px-2 py-1 rounded bg-red-100 text-red-700 text-xs font-semibold">Unpaid</span>
                  @endif
               </td>
               <td class="px-3 py-2 whitespace-nowrap text-sm flex flex-col sm:flex-row gap-2">
                  <button class="inline-block px-3 py-1 rounded bg-gray-200 text-gray-700 text-xs font-semibold hover:bg-gray-300 transition" onclick="document.getElementById('detailsModal{{ $ticket->id }}').showModal()">View Details</button>
                  @if(($ticket->status ?? 'unpaid') !== 'paid' && ($ticket->status ?? 'unpaid') !== 'resolved')
                  <button class="inline-block px-3 py-1 rounded bg-blue-600 text-white text-xs font-semibold hover:bg-blue-700 transition" onclick="document.getElementById('payModal{{ $ticket->id }}').showModal()">Pay</button>
                  <form method="POST" action="{{ route('tickets.resolved', $ticket->id) }}" style="display:inline-block">
                     @csrf
                     <button type="submit" class="inline-block px-3 py-1 rounded bg-blue-500 text-white text-xs font-semibold hover:bg-blue-700 transition">Resolved</button>
                  </form>
                  @elseif(($ticket->status ?? 'unpaid') === 'resolved' && $tab === 'resolved')
                  <form method="POST" action="{{ route('tickets.restore', $ticket->id) }}" style="display:inline-block">
                     @csrf
                     <button type="submit" class="inline-block px-3 py-1 rounded bg-yellow-500 text-white text-xs font-semibold hover:bg-yellow-600 transition">Restore</button>
                  </form>
                  @elseif(($ticket->status ?? 'unpaid') === 'resolved')
                  <button class="inline-block px-3 py-1 rounded bg-blue-100 text-blue-700 text-xs font-semibold cursor-not-allowed" disabled>Resolved</button>
                  @else
                  <button class="inline-block px-3 py-1 rounded bg-green-100 text-green-700 text-xs font-semibold cursor-not-allowed" disabled>Paid</button>
                  @endif
                  <!-- Details Modal -->
                  <dialog id="detailsModal{{ $ticket->id }}" class="rounded-xl shadow-xl p-0 w-full max-w-lg">
                     <div class="p-6">
                        <h3 class="text-lg font-bold mb-6">Ticket #{{ $ticket->ticket_no }} Details</h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                           <div class="flex flex-col">
                              <span class="text-xs font-semibold text-gray-500">License No</span>
                              <span class="text-sm">{{ $ticket->driver_license_no }}</span>
                           </div>
                           <div class="flex flex-col">
                              <span class="text-xs font-semibold text-gray-500">Driver Name</span>
                              <span class="text-sm">{{ $ticket->driver_name }}</span>
                           </div>
                           <div class="flex flex-col">
                              <span class="text-xs font-semibold text-gray-500">Driver Address</span>
                              <span class="text-sm">{{ $ticket->driver_address }}</span>
                           </div>
                           <div class="flex flex-col">
                              <span class="text-xs font-semibold text-gray-500">Vehicle Plate No</span>
                              <span class="text-sm">{{ $ticket->vehicle_plate_no }}</span>
                           </div>
                           <div class="flex flex-col">
                              <span class="text-xs font-semibold text-gray-500">Make</span>
                              <span class="text-sm">{{ $ticket->make ?? '—' }}</span>
                           </div>
                           <div class="flex flex-col">
                              <span class="text-xs font-semibold text-gray-500">Color</span>
                              <span class="text-sm">{{ $ticket->color ?? '—' }}</span>
                           </div>
                           <div class="flex flex-col">
                              <span class="text-xs font-semibold text-gray-500">Registered Owner</span>
                              <span class="text-sm">{{ $ticket->registered_owner }}</span>
                           </div>
                           <div class="flex flex-col">
                              <span class="text-xs font-semibold text-gray-500">Registered Address</span>
                              <span class="text-sm">{{ $ticket->registered_address }}</span>
                           </div>
                           <div class="flex flex-col">
                              <span class="text-xs font-semibold text-gray-500">Issued At</span>
                              <span class="text-sm">{{ optional($ticket->issued_at)->format('Y-m-d H:i') }}</span>
                           </div>
                           <div class="flex flex-col">
                              <span class="text-xs font-semibold text-gray-500">Status</span>
                              <span class="text-sm">{{ ucfirst($ticket->status ?? 'unpaid') }}</span>
                           </div>
                           @if(($ticket->status ?? 'unpaid') === 'paid' && $ticket->latestPayment)
                           <div class="flex flex-col">
                              <span class="text-xs font-semibold text-gray-500">Paid at</span>
                              <span class="text-sm">{{ $ticket->latestPayment->created_at->format('Y-m-d H:i') }}</span>
                           </div>
                           @endif
                        </div>
                        <div class="mb-4">
                           <span class="text-xs font-semibold text-gray-500">Violations</span>
                           <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 mt-2">
                              @forelse($ticket->violations as $violation)
                              <div class="flex flex-col border rounded px-2 py-1 bg-gray-50">
                                 <span class="font-medium">{{ $violation->name }}</span>
                                 <span class="text-xs text-gray-500">₱{{ number_format($violation->price,2) }}</span>
                              </div>
                              @empty
                              <div class="text-gray-400">None</div>
                              @endforelse
                           </div>
                           <div class="mt-3 text-right text-sm font-bold">
                              Total: ₱{{ number_format($ticket->violations->sum('price'),2) }}
                           </div>
                        </div>
                        <div class="flex justify-end gap-2 mt-6">
                           <a href="{{ route('tickets.edit', $ticket) }}" class="px-4 py-2 rounded bg-yellow-500 text-white font-semibold hover:bg-yellow-600 transition">Edit</a>
                           <form action="{{ route('tickets.destroy', $ticket) }}" method="POST" onsubmit="return confirm('Delete this ticket?');">
                              @csrf
                              @method('DELETE')
                              <button type="submit" class="px-4 py-2 rounded bg-red-600 text-white font-semibold hover:bg-red-700 transition">Delete</button>
                           </form>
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
                           <input type="number" step="0.01" name="amount_paid" id="amountPaid{{ $ticket->id }}" value="{{ number_format($ticket->totalPenalty(),2,'.','') }}" class="w-full border rounded px-3 py-2 bg-gray-100" readonly required>
                        </div>
                        <div class="mb-3">
                           <label class="block text-sm font-medium mb-1">Violations</label>
                           <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 mt-2">
                              @foreach($ticket->violations as $violation)
                              <div class="flex items-center gap-2 border rounded px-2 py-1 bg-gray-50">
                                 <input type="checkbox" class="violation-checkbox" data-ticket="{{ $ticket->id }}" name="violations[]" value="{{ $violation->id }}" checked>
                                 <span class="font-medium flex-1 break-words truncate max-w-[8rem]">{{ $violation->name }}</span>
                                 <input type="number" step="0.01" name="violation_prices[{{ $violation->id }}]" value="{{ number_format($violation->price,2,'.','') }}" class="w-20 border rounded px-2 py-1 violation-price" data-ticket="{{ $ticket->id }}">
                              </div>
                              @endforeach
                           </div>
                        </div>
                        <script>
                           document.addEventListener('DOMContentLoaded', function() {
                               function recalcTotal(ticketId) {
                                   let total = 0;
                                   document.querySelectorAll('#payModal'+ticketId+' .violation-checkbox').forEach(function(cb) {
                                       if(cb.checked) {
                                           let priceInput = cb.parentElement.querySelector('.violation-price');
                                           let price = parseFloat(priceInput.value) || 0;
                                           total += price;
                                       }
                                   });
                                   document.getElementById('amountPaid'+ticketId).value = total.toFixed(2);
                               }
                               @foreach($tickets as $t)
                               document.querySelectorAll('#payModal{{ $t->id }} .violation-checkbox, #payModal{{ $t->id }} .violation-price').forEach(function(el) {
                                   el.addEventListener('change', function() {
                                       recalcTotal({{ $t->id }});
                                   });
                               });
                               @endforeach
                           });
                        </script>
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
                           <button type="submit" class="px-4 py-2 rounded bg-blue-600 text-white font-semibold hover:bg-blue-700 transition" onclick="window.setTimeout(function(){document.getElementById('receiptModal{{ $ticket->id }}').showModal();}, 500);">Submit Payment</button>
                        </div>
                     </form>
                  </dialog>
                  <!-- Receipt Modal -->
                  <dialog id="receiptModal{{ $ticket->id }}" class="rounded-xl shadow-xl p-0 w-full max-w-lg">
                     <div class="p-6">
                        <h3 class="text-lg font-bold mb-6 text-center">Payment Receipt</h3>
                        <div class="mb-4 text-center">
                           <span class="block text-xs font-semibold text-gray-500">Ticket #</span>
                           <span class="block text-lg font-bold">{{ $ticket->ticket_no }}</span>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                           <div class="flex flex-col">
                              <span class="text-xs font-semibold text-gray-500">Driver Name</span>
                              <span class="text-sm">{{ $ticket->driver_name }}</span>
                           </div>
                           <div class="flex flex-col">
                              <span class="text-xs font-semibold text-gray-500">License No</span>
                              <span class="text-sm">{{ $ticket->driver_license_no }}</span>
                           </div>
                           <div class="flex flex-col">
                              <span class="text-xs font-semibold text-gray-500">Vehicle Plate No</span>
                              <span class="text-sm">{{ $ticket->vehicle_plate_no }}</span>
                           </div>
                           <div class="flex flex-col">
                              <span class="text-xs font-semibold text-gray-500">Paid at</span>
                              <span class="text-sm">{{ optional($ticket->paid_at)->format('Y-m-d H:i') }}</span>
                           </div>
                        </div>
                        <div class="mb-4">
                           <span class="text-xs font-semibold text-gray-500">Violations</span>
                           <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 mt-2">
                              @forelse($ticket->violations as $violation)
                              <div class="flex flex-col border rounded px-2 py-1 bg-gray-50">
                                 <span class="font-medium">{{ $violation->name }}</span>
                                 <span class="text-xs text-gray-500">₱{{ number_format($violation->price,2) }}</span>
                              </div>
                              @empty
                              <div class="text-gray-400">None</div>
                              @endforelse
                           </div>
                           <div class="mt-3 text-right text-sm font-bold">
                              Total Paid: ₱{{ number_format($ticket->violations->sum('price'),2) }}
                           </div>
                        </div>
                        <div class="mb-4">
                           <span class="block text-xs font-semibold text-gray-500">Payment Method</span>
                           <span class="block text-sm">{{ $ticket->payment_method ?? '—' }}</span>
                        </div>
                        <div class="mb-4">
                           <span class="block text-xs font-semibold text-gray-500">Reference No</span>
                           <span class="block text-sm">{{ $ticket->reference_no ?? '—' }}</span>
                        </div>
                        <div class="flex justify-end gap-2 mt-6">
                           <button type="button" class="px-4 py-2 rounded bg-gray-200 text-gray-700 font-semibold hover:bg-gray-300 transition" onclick="document.getElementById('receiptModal{{ $ticket->id }}').close()">Close</button>
                           <button type="button" class="px-4 py-2 rounded bg-blue-600 text-white font-semibold hover:bg-blue-700 transition" onclick="window.location.href='{{ route('tickets.index') }}'">Go to Tickets</button>
                        </div>
                     </div>
                  </dialog>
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
<script>
   function sortTable(tableId, col) {
       var table = document.getElementById(tableId);
       var rows = Array.from(table.tBodies[0].rows);
       var asc = table.getAttribute('data-sort-asc-'+col) !== 'true';
       rows.sort(function(a, b) {
           var x = a.cells[col].innerText.trim().toLowerCase();
           var y = b.cells[col].innerText.trim().toLowerCase();
           if (!isNaN(x) && !isNaN(y)) { x = parseFloat(x); y = parseFloat(y); }
           return asc ? (x > y ? 1 : x < y ? -1 : 0) : (x < y ? 1 : x > y ? -1 : 0);
       });
       rows.forEach(r => table.tBodies[0].appendChild(r));
       table.setAttribute('data-sort-asc-'+col, asc);
       }
       // Search filter
       const searchInput = document.querySelector('input[name="search"]');
       if(searchInput) {
       searchInput.addEventListener('input', function() {
           const val = this.value.toLowerCase();
           document.querySelectorAll('#ticketsTable tbody tr').forEach(row => {
           row.style.display = Array.from(row.cells).some(cell => cell.innerText.toLowerCase().includes(val)) ? '' : 'none';
           });
       });
       }
   
       function exportTableToExcel(tableID) {
       var table = document.getElementById(tableID).cloneNode(true);
       // Remove action column from each row
       var rows = table.rows;
       for (var i = 0; i < rows.length; i++) {
           var lastCell = rows[i].cells[rows[i].cells.length - 1];
           if (lastCell && (lastCell.textContent.trim().toLowerCase() === 'action' || i === 0)) {
           lastCell.remove();
           }
       }
       var wb = XLSX.utils.table_to_book(table, {sheet:"Sheet1"});
       XLSX.writeFile(wb, 'tickets.xlsx');
       }
       function exportTableToPDF(tableID) {
       var table = document.getElementById(tableID).cloneNode(true);
       // Remove action column from each row
       var rows = table.rows;
       for (var i = 0; i < rows.length; i++) {
           var lastCell = rows[i].cells[rows[i].cells.length - 1];
           if (lastCell && (lastCell.textContent.trim().toLowerCase() === 'action' || i === 0)) {
           lastCell.remove();
           }
       }
       var doc = new jspdf.jsPDF();
       doc.autoTable({ html: table });
       doc.save('tickets.pdf');
   }
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.7.0/jspdf.plugin.autotable.min.js"></script>
@endsection
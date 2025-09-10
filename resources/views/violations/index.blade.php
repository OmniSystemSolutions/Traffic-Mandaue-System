@extends('layouts.app')

@section('content')
    <main class="pt-16 lg:ml-64 px-4">
    <div class="p-6 lg:ml-34 pt-20">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-4 gap-2">
        <h1 class="text-2xl font-bold text-gray-800">Violations</h1>
        <a href="{{ route('violations.create') }}" class="inline-block px-4 py-2 rounded bg-blue-600 text-white font-semibold shadow hover:bg-blue-700 transition">Add Violation</a>
    </div>

    @if(session('success'))
        <div class="mb-4 px-4 py-2 rounded bg-green-100 text-green-700 text-sm font-semibold">{{ session('success') }}</div>
    @endif

        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-4 gap-2">
            <form method="GET" class="w-full sm:w-1/2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search violations..." class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </form>
            <div class="flex gap-2 mt-2 sm:mt-0">
                <button onclick="exportTableToExcel('violationsTable')" class="px-4 py-2 rounded bg-green-600 text-white font-semibold shadow hover:bg-green-700 transition">Export to Excel</button>
                <button onclick="exportTableToPDF('violationsTable')" class="px-4 py-2 rounded bg-red-600 text-white font-semibold shadow hover:bg-red-700 transition">Export to PDF</button>
            </div>
        </div>
        <div class="overflow-x-auto bg-white rounded-xl shadow">
                <table class="min-w-full divide-y divide-gray-200" id="violationsTable" data-sort-asc-0="true" data-sort-asc-1="true">
                        <thead class="bg-gray-50">
    <tr>
        <th class="px-3 py-2 text-xs font-semibold text-gray-600 text-left cursor-pointer" onclick="sortTable('violationsTable',0)">
            Name <svg class="inline w-3 h-3 ml-1 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M19 9l-7 7-7-7"/></svg>
        </th>
        <th class="px-3 py-2 text-xs font-semibold text-gray-600 text-left cursor-pointer" onclick="sortTable('violationsTable',1)">
            Fines <svg class="inline w-3 h-3 ml-1 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M19 9l-7 7-7-7"/></svg>
        </th>
        <th class="px-3 py-2 text-xs font-semibold text-gray-600 text-center">Add To Issue Ticket</th>
        <th class="px-3 py-2 text-xs font-semibold text-gray-600 text-left">Actions</th>
    </tr>
</thead>
                        <tbody class="divide-y divide-gray-100">
            @forelse($violations as $v)
                <tr class="hover:bg-gray-50">
                    <td class="px-3 py-2 whitespace-nowrap text-sm font-medium text-gray-900">{{ $v->name }}</td>
                    <td class="px-3 py-2 whitespace-nowrap text-sm">{{ number_format($v->price, 2) }}</td>
                    <td class="px-3 py-2 whitespace-nowrap text-sm text-center">
                        <input type="checkbox" 
                            class="checklist-toggle accent-blue-600" 
                            data-id="{{ $v->id }}" 
                            {{ $v->is_checklist ? 'checked' : '' }}>
                    </td>
                    <td class="px-3 py-2 whitespace-nowrap text-sm flex flex-col sm:flex-row gap-2">
                        <a href="{{ route('violations.edit', $v) }}" class="inline-block px-3 py-1 rounded bg-gray-200 text-gray-700 text-xs font-semibold hover:bg-gray-300 transition">Edit</a>
                        <form action="{{ route('violations.destroy', $v) }}" method="POST" onsubmit="return confirm('Delete this violation?');">
                            @csrf
                            @method('DELETE')
                            <button class="inline-block px-3 py-1 rounded bg-red-600 text-white text-xs font-semibold hover:bg-red-700 transition">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="px-3 py-6 text-center text-gray-500">No violations found.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $violations->links() }}</div>
    </div>
    </main>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.7.0/jspdf.plugin.autotable.min.js"></script>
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
            document.querySelectorAll('#violationsTable tbody tr').forEach(row => {
              row.style.display = Array.from(row.cells).some(cell => cell.innerText.toLowerCase().includes(val)) ? '' : 'none';
            });
          });
        }

        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('.checklist-toggle').forEach(cb => {
                cb.addEventListener('change', function() {

                    let id = this.dataset.id;
                    let checked = this.checked ? 1 : 0;

                    fetch(`/violations/${id}/toggle-checklist`, {
                        method: 'PATCH',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            is_checklist: checked
                        })
                    })
                    .then(res => res.json())
                    .then(data => {
                        console.log("✅ Updated:", data);
                        location.reload();
                    })
                    .catch(err => console.error("❌ Error:", err));
                });
            });
        });

        function exportTableToExcel(tableID) {
          var table = document.getElementById(tableID).cloneNode(true);
          var headerRow = table.rows[0];
          // Find index of 'Add To Issue Ticket' column
          var addToIssueIdx = -1;
          for (var i = 0; i < headerRow.cells.length; i++) {
            if (headerRow.cells[i].textContent.trim().toLowerCase() === 'add to issue ticket') {
              addToIssueIdx = i;
              break;
            }
          }
          // Remove 'Add To Issue Ticket' column from all rows
          if (addToIssueIdx !== -1) {
            for (var r = 0; r < table.rows.length; r++) {
              table.rows[r].deleteCell(addToIssueIdx);
            }
          }
          // Remove action column as before
          var lastIdx = table.rows[0].cells.length - 1;
          for (var r = 0; r < table.rows.length; r++) {
            if (table.rows[r].cells[lastIdx] && (table.rows[r].cells[lastIdx].textContent.trim().toLowerCase() === 'action' || r === 0)) {
              table.rows[r].deleteCell(lastIdx);
            }
          }
          var wb = XLSX.utils.table_to_book(table, {sheet:"Sheet1"});
          XLSX.writeFile(wb, 'violations.xlsx');
        }
        function exportTableToPDF(tableID) {
          var table = document.getElementById(tableID).cloneNode(true);
          var headerRow = table.rows[0];
          // Find index of 'Add To Issue Ticket' column
          var addToIssueIdx = -1;
          for (var i = 0; i < headerRow.cells.length; i++) {
            if (headerRow.cells[i].textContent.trim().toLowerCase() === 'add to issue ticket') {
              addToIssueIdx = i;
              break;
            }
          }
          // Remove 'Add To Issue Ticket' column from all rows
          if (addToIssueIdx !== -1) {
            for (var r = 0; r < table.rows.length; r++) {
              table.rows[r].deleteCell(addToIssueIdx);
            }
          }
          // Remove action column as before
          var lastIdx = table.rows[0].cells.length - 1;
          for (var r = 0; r < table.rows.length; r++) {
            if (table.rows[r].cells[lastIdx] && (table.rows[r].cells[lastIdx].textContent.trim().toLowerCase() === 'action' || r === 0)) {
              table.rows[r].deleteCell(lastIdx);
            }
          }
          var doc = new jspdf.jsPDF();
          doc.autoTable({ html: table });
          doc.save('violations.pdf');
        }
    </script>
@endsection

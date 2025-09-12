@extends('layouts.app')
@section('content')
<main class="pt-16 lg:ml-64 px-4">
    <div class="p-6 lg:ml-34 pt-20">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-4 gap-2">
            <h1 class="text-2xl font-bold text-gray-800">Payments History</h1>
        </div>
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-4 gap-2">
            <form method="GET" class="w-full sm:w-1/2">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search payments..." class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </form>
            <div class="flex gap-2 mt-2 sm:mt-0">
                <button onclick="exportTableToExcel('paymentsTable')" class="px-4 py-2 rounded bg-green-600 text-white font-semibold shadow hover:bg-green-700 transition">Export to Excel</button>
                <button onclick="exportTableToPDF('paymentsTable')" class="px-4 py-2 rounded bg-red-600 text-white font-semibold shadow hover:bg-red-700 transition">Export to PDF</button>
            </div>
        </div>
        <div class="overflow-x-auto bg-white rounded-xl shadow">
            <table class="min-w-full divide-y divide-gray-200" id="paymentsTable">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Violators Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Enforcer Name</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Payment Method</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($payments as $payment)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 whitespace-nowrap">{{ $payment['driver_name'] }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $payment['enforcer_name'] }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">{{ $payment['payment_method'] }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if(is_numeric($payment['amount']))
                                    ₱{{ number_format($payment['amount'], 2) }}
                                @else
                                    {{ $payment['amount'] }}
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</main>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.7.0/jspdf.plugin.autotable.min.js"></script>
<script>
function exportTableToExcel(tableID) {
  var table = document.getElementById(tableID).cloneNode(true);
  // No columns removed, export all including amount
  var wb = XLSX.utils.table_to_book(table, {sheet:"Sheet1"});
  XLSX.writeFile(wb, 'payments.xlsx');
}
function exportTableToPDF(tableID) {
  var table = document.getElementById(tableID).cloneNode(true);
  // No columns removed, export all including amount
  var doc = new jspdf.jsPDF();
  doc.autoTable({ html: table });
  doc.save('payments.pdf');
}
</script>
@endsection

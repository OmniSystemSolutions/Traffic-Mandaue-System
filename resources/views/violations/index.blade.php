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

    <div class="overflow-x-auto bg-white rounded-xl shadow">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-3 py-2 text-xs font-semibold text-gray-600 text-left">Name</th>
                    <th class="px-3 py-2 text-xs font-semibold text-gray-600 text-left">Price</th>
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

    <script>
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
    </script>
@endsection

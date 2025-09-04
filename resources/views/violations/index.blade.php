@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Violations</h1>
        <a href="{{ route('violations.create') }}" class="btn btn-primary">Add Violation</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body p-0">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Price</th>
                        <th class="text-center">Add To Issue Ticket</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($violations as $v)
                    <tr>
                        <td>{{ $v->name }}</td>
                        <td>{{ number_format($v->price, 2) }}</td>
                        <td class="text-center">
                            <input type="checkbox" 
                                    class="checklist-toggle" 
                                    data-id="{{ $v->id }}" 
                                    {{ $v->is_checklist ? 'checked' : '' }}>
                        </td>
                        <td class="d-flex gap-2">
                            <a href="{{ route('violations.edit', $v) }}" class="btn btn-sm btn-secondary">Edit</a>
                            <form action="{{ route('violations.destroy', $v) }}" method="POST" onsubmit="return confirm('Delete this violation?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center">No violations found.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $violations->links() }}
    </div>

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

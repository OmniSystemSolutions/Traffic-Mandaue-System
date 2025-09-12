@extends('layouts.app')

@section('content')
    <main class="pt-16 lg:ml-64 px-4">
    <div class="p-6 lg:ml-34 pt-20">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-4 gap-2">
        <h1 class="text-2xl font-bold text-gray-800">Users</h1>
        <a href="{{ route('users.create') }}" class="inline-block px-4 py-2 rounded bg-blue-600 text-white font-semibold shadow hover:bg-blue-700 transition">Add User</a>
    </div>

    @if(session('success'))
        <div class="mb-4 px-4 py-2 rounded bg-green-100 text-green-700 text-sm font-semibold">{{ session('success') }}</div>
    @endif

    <div class="overflow-x-auto bg-white rounded-xl shadow">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-3 py-2 text-xs font-semibold text-gray-600 text-left">Name</th>
                    <th class="px-3 py-2 text-xs font-semibold text-gray-600 text-left">Email</th>
                    <th class="px-3 py-2 text-xs font-semibold text-gray-600 text-left">Username</th>
                    <th class="px-3 py-2 text-xs font-semibold text-gray-600 text-left">Role</th>
                    <th class="px-3 py-2 text-xs font-semibold text-gray-600 text-left">Ticket Start</th>
                    <th class="px-3 py-2 text-xs font-semibold text-gray-600 text-left">Ticket End</th>
                    <th class="px-3 py-2 text-xs font-semibold text-gray-600 text-left">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
            @foreach($users as $u)
                <tr class="hover:bg-gray-50">
                    <td class="px-3 py-2 whitespace-nowrap text-sm font-medium text-gray-900">{{ $u->name }}</td>
                    <td class="px-3 py-2 whitespace-nowrap text-sm">{{ $u->email }}</td>
                    <td class="px-3 py-2 whitespace-nowrap text-sm">{{ $u->username }}</td>
                    <td class="px-3 py-2 whitespace-nowrap text-sm">{{ ucfirst($u->role) }}</td>
                    <td class="px-3 py-2 whitespace-nowrap text-sm">{{ $u->ticket_start ?? '-' }}</td>
                    <td class="px-3 py-2 whitespace-nowrap text-sm">{{ $u->ticket_end ?? '-' }}</td>
                    <td class="px-3 py-2 whitespace-nowrap text-sm flex flex-col sm:flex-row gap-2">
                        <a href="{{ route('users.edit', $u) }}" class="inline-block px-3 py-1 rounded bg-gray-200 text-gray-700 text-xs font-semibold hover:bg-gray-300 transition">Edit</a>
                        <form action="{{ route('users.destroy', $u) }}" method="POST" onsubmit="return confirm('Delete this user?');">
                            @csrf
                            @method('DELETE')
                            <button class="inline-block px-3 py-1 rounded bg-red-600 text-white text-xs font-semibold hover:bg-red-700 transition">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $users->links() }}</div>
    </div>
    </main>
@endsection

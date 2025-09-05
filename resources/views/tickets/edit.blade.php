@extends('layouts.app')

@section('content')
        <div class="pt-16 lg:ml-64 px-4">
            <div class="p-6 lg:ml-34 pt-20">
                <h1 class="text-2xl font-bold mb-6 text-gray-800">Edit Ticket</h1>

                @if($errors->any())
                    <div class="mb-4 px-4 py-2 rounded bg-red-100 text-red-700 text-sm font-semibold">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('tickets.update', $ticket) }}" method="POST" class="bg-white rounded-xl shadow p-6 max-w-2xl mx-auto">
                    @csrf
                    @method('PUT')
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Ticket No</label>
                        <input name="ticket_no" value="{{ old('ticket_no', $ticket->ticket_no) }}" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Driver Name</label>
                        <input name="driver_name" value="{{ old('driver_name', $ticket->driver_name) }}" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Driver's License No.</label>
                        <input name="driver_license_no" value="{{ old('driver_license_no', $ticket->driver_license_no) }}" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Driver's Address</label>
                        <input name="driver_address" value="{{ old('driver_address', $ticket->driver_address) }}" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Vehicle Plate No</label>
                        <input name="vehicle_plate_no" value="{{ old('vehicle_plate_no', $ticket->vehicle_plate_no) }}" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Make</label>
                            <input name="make" value="{{ old('make', $ticket->make) }}" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Color</label>
                            <input name="color" value="{{ old('color', $ticket->color) }}" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Registered Owner</label>
                            <input name="registered_owner" value="{{ old('registered_owner', $ticket->registered_owner) }}" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Registered Address</label>
                        <textarea name="registered_address" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">{{ old('registered_address', $ticket->registered_address) }}</textarea>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Violations (check to add)</label>
                        <div class="space-y-2">
                            @foreach($violations as $v)
                                <label class="flex items-center">
                                    <input class="form-checkbox h-4 w-4 text-blue-600" type="checkbox" name="violations[]" value="{{ $v->id }}" id="v{{ $v->id }}" {{ in_array($v->id, $selected ?? []) ? 'checked' : '' }}>
                                    <span class="ml-2 text-gray-700">{{ $v->name }} (₱{{ number_format($v->price,2) }})</span>
                                </label>
                            @endforeach
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Issued At</label>
                        <input name="issued_at" type="datetime-local" value="{{ optional($ticket->issued_at)->format('Y-m-d\TH:i') }}" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div class="flex gap-2 mt-6">
                        <button class="bg-blue-600 text-white px-4 py-2 rounded font-semibold shadow hover:bg-blue-700 transition">Update</button>
                        <a href="{{ route('tickets.index') }}" class="inline-block px-4 py-2 rounded bg-gray-200 text-gray-700 font-semibold shadow hover:bg-gray-300 transition">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
@endsection

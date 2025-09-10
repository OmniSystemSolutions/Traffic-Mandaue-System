@extends('layouts.app')

@section('content')
        <div class="pt-16 lg:ml-64 px-4">
            <div class="p-6 lg:ml-34 pt-20">
                <h1 class="text-2xl font-bold mb-6 text-gray-800">Edit Violation</h1>

                @if($errors->any())
                    <div class="mb-4 px-4 py-2 rounded bg-red-100 text-red-700 text-sm font-semibold">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('violations.update', $violation) }}" method="POST" class="bg-white rounded-xl shadow p-6 max-w-lg mx-auto">
                    @csrf
                    @method('PUT')
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Name</label>
                        <input name="name" value="{{ old('name', $violation->name) }}" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Fines</label>
                        <input name="price" type="number" step="0.01" value="{{ old('price', $violation->price) }}" class="w-full border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500" required>
                    </div>

                    <div class="flex gap-2 mt-6">
                        <button class="bg-blue-600 text-white px-4 py-2 rounded font-semibold shadow hover:bg-blue-700 transition">Update</button>
                        <a href="{{ route('violations.index') }}" class="inline-block px-4 py-2 rounded bg-gray-200 text-gray-700 font-semibold shadow hover:bg-gray-300 transition">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
@endsection

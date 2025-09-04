@extends('layouts.app')

@section('content')
    <h1>Add Violation</h1>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('violations.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Name</label>
            <input name="name" value="{{ old('name') }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Price</label>
            <input name="price" type="number" step="0.01" value="{{ old('price') }}" class="form-control" required>
        </div>
        <div class="mb-3 form-check">
            <input type="checkbox" class="form-check-input" id="is_checklist" name="is_checklist" value="1"
                {{ old('is_checklist', true) ? 'checked' : '' }}>
            <label class="form-check-label" for="is_checklist">Show in Ticket Violation List</label>
        </div>

        <button class="btn btn-primary">Save</button>
        <a href="{{ route('violations.index') }}" class="btn btn-link">Cancel</a>
    </form>
@endsection

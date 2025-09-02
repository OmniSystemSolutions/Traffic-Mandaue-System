@extends('layouts.app')

@section('content')
    <h1>Edit Ticket #{{ $ticket->id }}</h1>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('tickets.update', $ticket) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Ticket No</label>
            <input name="ticket_no" value="{{ old('ticket_no', $ticket->ticket_no) }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Driver Name</label>
            <input name="driver_name" value="{{ old('driver_name', $ticket->driver_name) }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">License Number</label>
            <input name="driver_license_no" value="{{ old('driver_license_no', $ticket->driver_license_no) }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Driver Address</label>
            <input name="driver_address" value="{{ old('driver_address', $ticket->driver_address) }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Vehicle Plate No</label>
            <input name="vehicle_plate_no" value="{{ old('vehicle_plate_no', $ticket->vehicle_plate_no) }}" class="form-control" required>
        </div>
        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">Make</label>
                <input name="make" value="{{ old('make', $ticket->make) }}" class="form-control">
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Color</label>
                <input name="color" value="{{ old('color', $ticket->color) }}" class="form-control">
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Registered Owner</label>
                <input name="registered_owner" value="{{ old('registered_owner', $ticket->registered_owner) }}" class="form-control">
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label">Registered Address</label>
            <textarea name="registered_address" class="form-control">{{ old('registered_address', $ticket->registered_address) }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Violations (check to add)</label>
            @foreach($violations as $v)
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="violations[]" value="{{ $v->id }}" id="v{{ $v->id }}" {{ in_array($v->id, $selected ?? []) ? 'checked' : '' }}>
                    <label class="form-check-label" for="v{{ $v->id }}">{{ $v->name }} ({{ number_format($v->price,2) }})</label>
                </div>
            @endforeach
        </div>
        <div class="mb-3">
            <label class="form-label">Issued At</label>
            <input name="issued_at" type="datetime-local" value="{{ optional($ticket->issued_at)->format('Y-m-d\TH:i') }}" class="form-control">
        </div>
        <div class="mb-3">
            <label class="form-label">Paid At</label>
            <input name="paid_at" type="datetime-local" value="{{ optional($ticket->paid_at)->format('Y-m-d\TH:i') }}" class="form-control">
        </div>

        <button class="btn btn-primary">Update</button>
        <a href="{{ route('tickets.index') }}" class="btn btn-link">Cancel</a>
    </form>
@endsection

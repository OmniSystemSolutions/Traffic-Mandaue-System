@extends('layouts.app')

@section('content')
    <h1>Issue New Ticket</h1>

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('tickets.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label class="form-label">Ticket No</label>
            <input name="ticket_no" value="{{ old('ticket_no') }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Driver Name</label>
            <input name="driver_name" value="{{ old('driver_name') }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">License Number</label>
            <input name="driver_license_no" value="{{ old('driver_license_no') }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Driver Address</label>
            <input name="driver_address" value="{{ old('driver_address') }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Vehicle Plate No</label>
            <input name="vehicle_plate_no" value="{{ old('vehicle_plate_no') }}" class="form-control" required>
        </div>
        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">Make</label>
                <input name="make" value="{{ old('make') }}" class="form-control">
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Color</label>
                <input name="color" value="{{ old('color') }}" class="form-control">
            </div>
            <div class="col-md-4 mb-3">
                <label class="form-label">Registered Owner</label>
                <input name="registered_owner" value="{{ old('registered_owner') }}" class="form-control">
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label">Registered Address</label>
            <textarea name="registered_address" class="form-control">{{ old('registered_address') }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Violations (check to add)</label>
            @foreach($violations as $v)
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="violations[]" value="{{ $v->id }}" id="v{{ $v->id }}">
                    <label class="form-check-label" for="v{{ $v->id }}">{{ $v->name }} ({{ number_format($v->price,2) }})</label>
                </div>
            @endforeach
        </div>
        <div class="mb-3">
            <label class="form-label">Date & Time</label>
            <input name="date_time" type="datetime-local" value="{{ old('date_time') }}" class="form-control">
        </div>

        <button class="btn btn-primary">Save</button>
        <a href="{{ route('tickets.index') }}" class="btn btn-link">Cancel</a>
    </form>
@endsection

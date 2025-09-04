@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1>Tickets</h1>
        <a href="{{ route('tickets.create') }}" class="btn btn-primary">Issue Ticket</a>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>Ticket #</th>
                        <th>Driver Name</th>
                        <th>License No</th>
                        <th>Driver Address</th>
                        <th>Vehicle Plate No</th>
                        <th>Make</th>
                        <th>Color</th>
                        <th>Registered Owner</th>
                        <th>Registered Address</th>
                        <th>Date & Time</th>
                        <th>Issued At</th>
                        <th>Violations</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($tickets as $ticket)
                    <tr>
                        <td>{{ $ticket->ticket_no }}</td>
                        <td>{{ $ticket->driver_name }}</td>
                        <td>{{ $ticket->driver_license_no }}</td>
                        <td>{{ $ticket->driver_address }}</td>
                        <td>{{ $ticket->vehicle_plate_no }}</td>
                        <td>{{ $ticket->make ?? '—' }}</td>
                        <td>{{ $ticket->color ?? '—' }}</td>
                        <td>{{ $ticket->registered_owner }}</td>
                        <td>{{ $ticket->registered_address }}</td>
                        <td>{{ optional($ticket->date_time)->format('Y-m-d H:i') }}</td>
                        <td>{{ optional($ticket->issued_at)->format('Y-m-d H:i') }}</td>

                        {{-- ✅ Violations column --}}
                        <td>
                            @if($ticket->violations->isNotEmpty())
                                <ul class="mb-0">
                                    @foreach($ticket->violations as $violation)
                                        <li>{{ $violation->name }} (₱{{ number_format($violation->pivot->penalty_price, 2) }})</li>
                                    @endforeach
                                </ul>
                            @else
                                —
                            @endif
                        </td>

                        <td>
                            @php $s = $ticket->status ?? 'unpaid'; @endphp
                            @if($s === 'paid')
                                <span class="badge bg-success">Paid</span>
                            @elseif($s === 'pending')
                                <span class="badge bg-warning text-dark">Pending</span>
                            @else
                                <span class="badge bg-danger">Unpaid</span>
                            @endif
                        </td>
                        <td class="d-flex gap-2">
                                                        <a href="{{ route('tickets.edit', $ticket) }}" class="btn btn-sm btn-secondary">Edit</a>

                                                        <!-- Payment button (opens modal) -->
                                                        @if(($ticket->status ?? 'unpaid') !== 'paid')
                                                            <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#payModal{{ $ticket->id }}">Pay</button>
                                                        @else
                                                            <button class="btn btn-sm btn-outline-success" disabled>Paid</button>
                                                        @endif

                                                        <!-- Form -->
                                                        <form action="{{ route('tickets.destroy', $ticket) }}" method="POST" onsubmit="return confirm('Delete this ticket?');">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button class="btn btn-sm btn-danger">Delete</button>
                                                        </form>

                                                        <!-- Payment Modal -->
                                                        <div class="modal fade" id="payModal{{ $ticket->id }}" tabindex="-1" aria-hidden="true">
                                                            <div class="modal-dialog">
                                                                <div class="modal-content">
                                                                    <div class="modal-header">
                                                                        <h5 class="modal-title">Record Payment for Ticket</h5>
                                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                    </div>
                                                                    <form method="POST" action="{{ route('tickets.markAsPaid', $ticket) }}">
                                                                    @csrf
                                                                    <div class="modal-body">
                                                                        <div class="mb-3">
                                                                                <label class="form-label">Ticket No</label>
                                                                                <input type="text" name="ticket_no" value="{{ $ticket->ticket_no }}" class="form-control" readonly>
                                                                        </div>
                                                                        <div class="mb-3">
                                                                                <label class="form-label">Driver Name</label>
                                                                                <input type="text" name="driver_name" value="{{ $ticket->driver_name }}" class="form-control" readonly>
                                                                        </div>
                                                                        <div class="mb-3">
                                                                                <label class="form-label">License Number</label>
                                                                                <input type="text" name="driver_license_no" value="{{ $ticket->driver_license_no }}" class="form-control" readonly>
                                                                        </div>
                                                                        <div class="mb-3">
                                                                                <label class="form-label">Driver Address</label>
                                                                                <input type="text" name="driver_address" value="{{ $ticket->driver_address }}" class="form-control" readonly>
                                                                        </div>
                                                                        <div class="mb-3">
                                                                                <label class="form-label">Vehicle Plate No</label>
                                                                                <input type="text" name="vehicle_plate_no" value="{{ $ticket->vehicle_plate_no }}" class="form-control" readonly>
                                                                        </div>
                                                                        <div class="mb-3">
                                                                                <label class="form-label">Vehicle Plate No</label>
                                                                                <input type="text" name="vehicle_plate_no" value="{{ $ticket->vehicle_plate_no }}" class="form-control" readonly>
                                                                        </div>

                                                                        <!-- ✅ Violations Display (readonly) -->
                                                                        <div class="mb-3">
                                                                            <label class="form-label">Violations</label>
                                                                            @if($ticket->violations->isNotEmpty())
                                                                                <ul class="list-group">
                                                                                    @foreach($ticket->violations as $violation)
                                                                                        <li class="list-group-item d-flex justify-content-between align-items-center">
                                                                                            {{ $violation->name }}
                                                                                            <span class="badge bg-primary">₱{{ number_format($violation->pivot->penalty_price, 2) }}</span>
                                                                                        </li>
                                                                                    @endforeach
                                                                                </ul>
                                                                            @else
                                                                                <p class="form-control-plaintext">No violations</p>
                                                                            @endif
                                                                        </div>

                                                                        <div class="mb-3">
                                                                                <label class="form-label">Amount Paid</label>
                                                                                <input type="number" step="0.01" name="amount_paid" value="{{ number_format($ticket->totalPenalty(),2,'.','') }}" class="form-control" required>
                                                                        </div>
                                                                        <div class="mb-3">
                                                                                <label class="form-label">Payment Method</label>
                                                                                <select name="payment_method" class="form-select" required>
                                                                                        <option value="gcash">Gcash</option>
                                                                                        <option value="bank">Bank Payment</option>
                                                                                        <option value="paymaya">PayMaya</option>
                                                                                        <option value="cash">Cash</option>
                                                                                </select>
                                                                        </div>

                                                                        <div class="mb-3">
                                                                                <label class="form-label">Reference No (optional)</label>
                                                                                <input type="text" name="reference_no" class="form-control">
                                                                        </div>
                                                                    </div>
                                                                    <div class="modal-footer">
                                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                                        <button type="submit" class="btn btn-primary">Submit Payment</button>
                                                                    </div>
                                                                    </form>
                                                                </div>
                                                            </div>
                                                        </div>
                                                </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="12" class="text-center">No tickets found.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $tickets->links() }}
    </div>
@endsection

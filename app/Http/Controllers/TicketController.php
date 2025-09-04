<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\Violation;
use App\Models\TicketViolation;
use App\Models\Payment;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    /**
     * Display a listing of the tickets.
     */
    public function index(Request $request)
    {
        $tickets = Ticket::with('violations')->orderBy('issued_at', 'desc')->paginate(10);

        return view('tickets.index', compact('tickets'));
    }

    /**
     * Show the form for creating a new ticket.
     */
    public function create()
    {
    $violations = Violation::orderBy('name')->get();
    return view('tickets.create', compact('violations'));
    }

    /**
     * Store a newly created ticket in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'ticket_no' => 'nullable|string|max:255',
            'driver_name' => 'required|string|max:255',
            'driver_license_no' => 'required|string|max:255',
            'driver_address' => 'required|string',
            'vehicle_plate_no' => 'required|string|max:255',
            'make' => 'nullable|string|max:255',
            'color' => 'nullable|string|max:255',
            'registered_owner' => 'nullable|string|max:255',
            'registered_address' => 'nullable|string',
            'date_time' => 'nullable|date',
            'issued_at' => 'nullable|date',
            'violations' => 'nullable|array',
            'violations.*' => 'exists:violations,id',
            'disposition' => 'nullable|string|in:Admit,Under Protest',
        ]);

        $data['issued_at'] = $data['issued_at'] ?? now();

        // Build attributes explicitly so DB insert always includes ticket_no
        $attributes = [
            'ticket_no' => $data['ticket_no'] ?? null,
            'driver_name' => $data['driver_name'],
            'driver_license_no' => $data['driver_license_no'],
            'driver_address' => $data['driver_address'],
            'vehicle_plate_no' => $data['vehicle_plate_no'],
            'make' => $data['make'] ?? null,
            'color' => $data['color'] ?? null,
            'registered_owner' => $data['registered_owner'] ?? null,
            'registered_address' => $data['registered_address'] ?? null,
            // map disposition string to 0/1
            'disposition' => isset($data['disposition']) && $data['disposition'] === 'Under Protest' ? 1 : 0,
            'date_time' => $data['date_time'] ?? null,
            'issued_at' => $data['issued_at'],
        ];

        // If ticket_no not provided, generate a unique one
        if (empty($attributes['ticket_no'])) {
            do {
                $candidate = 'T' . strtoupper(uniqid());
            } while (Ticket::where('ticket_no', $candidate)->exists());
            $attributes['ticket_no'] = $candidate;
        }

        $ticket = Ticket::create($attributes);

        // attach violations if any (create ticket_violations rows)
        if (! empty($data['violations'])) {
            foreach ($data['violations'] as $violationId) {
                $violation = Violation::find($violationId);
                if ($violation) {
                    TicketViolation::create([
                        'ticket_id' => $ticket->id,
                        'violation_id' => $violation->id,
                        'penalty_price' => $violation->price ?? 0,
                    ]);
                }
            }
        }

        return redirect()->route('tickets.index')->with('success', 'Ticket issued successfully.');
    }

    /**
     * Show the form for editing the specified ticket.
     */
    public function edit($id)
    {
        $ticket = Ticket::findOrFail($id);

    $violations = Violation::orderBy('name')->get();
    $selected = $ticket->ticketViolations()->pluck('violation_id')->toArray();

    return view('tickets.edit', compact('ticket', 'violations', 'selected'));
    }

    /**
     * Update the specified ticket in storage.
     */
    public function update(Request $request, $id)
    {
        $ticket = Ticket::findOrFail($id);
        $data = $request->validate([
            'ticket_no' => 'required|string|max:255',
            'driver_name' => 'required|string|max:255',
            'driver_license_no' => 'required|string|max:255',
            'vehicle_plate_no' => 'required|string|max:255',
            'make' => 'nullable|string|max:255',
            'color' => 'nullable|string|max:255',
            'registered_owner' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'disposition' => 'nullable|string|in:Admit,Under Protest',
            'date_time' => 'nullable|date',
            'issued_at' => 'nullable|date',
            'violations' => 'nullable|array',
            'violations.*' => 'exists:violations,id',
        ]);

        // map disposition if provided
        if (isset($data['disposition'])) {
            $data['disposition'] = $data['disposition'] === 'Under Protest' ? 1 : 0;
        }

        $ticket->update($data);

        // sync ticket violations
        if (isset($data['violations'])) {
            // delete existing
            $ticket->ticketViolations()->delete();
            foreach ($data['violations'] as $violationId) {
                $violation = Violation::find($violationId);
                if ($violation) {
                    TicketViolation::create([
                        'ticket_id' => $ticket->id,
                        'violation_id' => $violation->id,
                        'penalty_price' => $violation->price ?? 0,
                    ]);
                }
            }
        }

        return redirect()->route('tickets.index')->with('success', 'Ticket updated successfully.');
    }

    /**
     * Remove the specified ticket from storage.
     */
    public function destroy($id)
    {
        $ticket = Ticket::findOrFail($id);
        $ticket->delete();

        return redirect()->route('tickets.index')->with('success', 'Ticket deleted successfully.');
    }

    /**
     * Mark a ticket as paid.
     */
    public function markAsPaid(Request $request, $id)
    {
        $ticket = Ticket::findOrFail($id);

        // Prevent double payment if already paid
        if ($ticket->status === 'paid') {
            return redirect()->route('tickets.index')->with('info', 'Ticket is already marked as paid.');
        }

        $data = $request->validate([
            'amount_paid' => 'required|numeric|min:0',
            'payment_method' => 'required|string|max:50',
            'reference_no' => 'nullable|string|max:255',
        ]);

        // create a payment record
        $payment = Payment::create([
            'ticket_id' => $ticket->id,
            'amount_paid' => $data['amount_paid'],
            'payment_method' => $data['payment_method'],
            'reference_no' => $data['reference_no'] ?? null,
        ]);

        // update ticket status to paid
        $ticket->status = 'paid';
        $ticket->save();

        return redirect()->route('tickets.index')->with('success', 'Payment recorded and ticket marked as paid.');
    }
}

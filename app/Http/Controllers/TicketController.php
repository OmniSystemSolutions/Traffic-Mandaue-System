<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use App\Models\Ticket;
use App\Models\Violation;
use App\Models\TicketViolation;
use App\Models\Payment;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    /**
     * Restore a ticket to pending status.
     */
    public function restore($id)
    {
        $ticket = Ticket::findOrFail($id);
        if ($ticket->status === "pending") {
            return redirect()
                ->route("tickets.index", ["tab" => "pending"])
                ->with("info", "Ticket is already pending.");
        }
        $ticket->status = "pending";
        $ticket->save();
        return redirect()
            ->route("tickets.index", ["tab" => "pending"])
            ->with("success", "Ticket restored to pending.");
    }
    /**
     * Mark a ticket as resolved.
     */
    public function markAsResolved($id)
    {
        $ticket = Ticket::findOrFail($id);
        if ($ticket->status === "resolved") {
            return redirect()
                ->route("tickets.index", ["tab" => "resolved"])
                ->with("info", "Ticket is already marked as resolved.");
        }
        $ticket->status = "resolved";
        $ticket->save();
        return redirect()
            ->route("tickets.index", ["tab" => "resolved"])
            ->with("success", "Ticket marked as resolved.");
    }
    /**
     * Display a listing of the tickets.
     */
    public function index(Request $request)
    {
        $query = Ticket::with(["violations", "user", "driver"])->orderBy(
            "issued_at",
            "desc"
        );

        // --- TAB FILTERS ---
        $tab = $request->get("tab", "all");
        if ($tab === "pending") {
            $query->where("status", "pending");
        } elseif ($tab === "resolved") {
            $query->whereIn("status", ["resolved", "paid"]);
        }
        // default: 'all' (no filter)

        // --- EXTRA FILTERS ---
        if ($request->filled("filter_by") && $request->filled("filter_value")) {
            switch ($request->filter_by) {
                case "enforcer":
                    $query->where("user_id", $request->filter_value);
                    break;
                case "driver":
                    $query->where("driver_id", $request->filter_value);
                    break;
                case "violation":
                    $query->whereHas("violations", function ($q) use (
                        $request
                    ) {
                        $q->where("violations.id", $request->filter_value);
                    });
                    break;
            }
        }

        // --- SEARCH ---
        if ($request->filled("search")) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where("ticket_no", "like", "%{$search}%")
                    ->orWhere("vehicle_plate_no", "like", "%{$search}%")
                    ->orWhereHas(
                        "driver",
                        fn($d) => $d->where(
                            "driver_name",
                            "like",
                            "%{$search}%"
                        )
                    )
                    ->orWhereHas(
                        "user",
                        fn($u) => $u->where("name", "like", "%{$search}%")
                    );
            });
        }

        $tickets = $query->paginate(10)->withQueryString();

        // Lists for filters
        $enforcers = \App\Models\User::whereHas("tickets")->pluck("name", "id");
        $drivers = \App\Models\Driver::whereHas("tickets")->pluck(
            "driver_name",
            "id"
        );
        $violations = \App\Models\Violation::pluck("name", "id");

        return view(
            "tickets.index",
            compact("tickets", "enforcers", "drivers", "violations", "tab")
        );
    }

    /**
     * Show the form for creating a new ticket.
     */

    // public function create()
    // {
    //     $tickets = Ticket::all();
    //     $violations = Violation::orderBy('name')->get();
    //     return view('tickets.create', compact('tickets', 'violations'));
    // }

    public function create(Request $request)
    {
        $licenseNo = $request->input("license_no");
        $tickets = collect(); // empty by default

        if ($licenseNo) {
            $tickets = Ticket::with("driver", "violations")
                ->whereHas("driver", function ($q) use ($licenseNo) {
                    $q->where("driver_license_no", $licenseNo);
                })
                ->get();
        }

        $violations = Violation::orderBy("name")->get();

        return view(
            "tickets.create",
            compact("tickets", "licenseNo", "violations")
        );
    }

    /**
     * Store a newly created ticket in storage.
     */
    public function store(Request $request)
    {
        $user = auth()->user();

        // Generate ticket number based on user's range
        if ($user->role === "employee") {
            $ticketNo = $user->ticket_start;

            if (!$ticketNo || $ticketNo > $user->ticket_end) {
                return back()->withErrors([
                    "ticket_no" =>
                        "You have already used all your assigned ticket numbers.",
                ]);
            }

            // Increment ticket_start for the next ticket
            $user->ticket_start = $ticketNo + 1;
            $user->save();
        } else {
            $ticketNo = $request->ticket_no ?? "T" . strtoupper(uniqid());
        }

        $data = $request->validate([
            "driver_name" => "required|string|max:255",
            "driver_license_no" => "required|string|max:255",
            "driver_address" => "required|string",
            "vehicle_plate_no" => "required|string|max:255",
            "make" => "nullable|string|max:255",
            "color" => "nullable|string|max:255",
            "registered_owner" => "nullable|string|max:255",
            "registered_address" => "nullable|string",
            "date_time" => "nullable|date",
            "issued_at" => "nullable|date",
            "violations" => "nullable|array",
            "violations.*" => "exists:violations,id",
            "disposition" => "nullable|string|in:Admit,Under Protest",
        ]);

        $driver = Driver::firstOrCreate(
            ["driver_license_no" => $data["driver_license_no"]], // search only by unique field
            [
                "driver_name" => $data["driver_name"],
                "driver_address" => $data["driver_address"],
            ]
        );

        $ticket = Ticket::create([
            "ticket_no" => $ticketNo,
            "driver_id" => $driver->id,
            "user_id" => $user->id, // ✅ Save user
            "vehicle_plate_no" => $data["vehicle_plate_no"],
            "make" => $data["make"] ?? null,
            "color" => $data["color"] ?? null,
            "registered_owner" => $data["registered_owner"] ?? null,
            "registered_address" => $data["registered_address"] ?? null,
            "disposition" =>
                isset($data["disposition"]) &&
                $data["disposition"] === "Under Protest"
                    ? 1
                    : 0,
            "date_time" => $data["date_time"] ?? now(),
            "issued_at" => $data["issued_at"] ?? now(),
        ]);

        if (!empty($data["violations"])) {
            foreach ($data["violations"] as $violationId) {
                $violation = Violation::find($violationId);
                if ($violation) {
                    TicketViolation::create([
                        "ticket_id" => $ticket->id,
                        "violation_id" => $violation->id,
                        "penalty_price" => $violation->price ?? 0,
                    ]);
                }
            }
        }

        return redirect()
            ->route("tickets.create")
            ->with("success", "Ticket issued successfully.");
    }

    /**
     * Show the form for editing the specified ticket.
     */
    public function edit($id)
    {
        $ticket = Ticket::findOrFail($id);

        $violations = Violation::orderBy("name")->get();
        $selected = $ticket
            ->ticketViolations()
            ->pluck("violation_id")
            ->toArray();

        return view(
            "tickets.edit",
            compact("ticket", "violations", "selected")
        );
    }

    /**
     * Update the specified ticket in storage.
     */
    public function update(Request $request, $id)
    {
        $ticket = Ticket::findOrFail($id);

        $data = $request->validate([
            "ticket_no" => "required|string|max:255",
            "driver_name" => "required|string|max:255",
            "driver_license_no" => "required|string|max:255",
            "vehicle_plate_no" => "required|string|max:255",
            "make" => "nullable|string|max:255",
            "color" => "nullable|string|max:255",
            "registered_owner" => "nullable|string|max:255",
            "address" => "nullable|string",
            "disposition" => "nullable|string|in:Admit,Under Protest",
            "date_time" => "nullable|date",
            "issued_at" => "nullable|date",
            "violations" => "nullable|array",
            "violations.*" => "exists:violations,id",
        ]);

        // map disposition if provided
        if (isset($data["disposition"])) {
            $data["disposition"] =
                $data["disposition"] === "Under Protest" ? 1 : 0;
        }

        $driver = Driver::updateOrCreate(
            ["driver_license_no" => $data["driver_license_no"]], // match by license
            [
                "driver_name" => $data["driver_name"],
                "driver_address" => $data["address"] ?? null,
            ]
        );

        $data["driver_id"] = $driver->id;

        $ticket->update($data);

        // sync ticket violations
        if (isset($data["violations"])) {
            // delete existing
            $ticket->ticketViolations()->delete();
            foreach ($data["violations"] as $violationId) {
                $violation = Violation::find($violationId);
                if ($violation) {
                    TicketViolation::create([
                        "ticket_id" => $ticket->id,
                        "violation_id" => $violation->id,
                        "penalty_price" => $violation->price ?? 0,
                    ]);
                }
            }
        }

        return redirect()
            ->route("tickets.index")
            ->with("success", "Ticket updated successfully.");
    }

    /**
     * Remove the specified ticket from storage.
     */
    public function destroy($id)
    {
        $ticket = Ticket::findOrFail($id);
        $ticket->delete();

        return redirect()
            ->route("tickets.index")
            ->with("success", "Ticket deleted successfully.");
    }

    /**
     * Mark a ticket as paid.
     */
    public function markAsPaid(Request $request, $id)
    {
        $ticket = Ticket::findOrFail($id);

        // Prevent double payment if already paid
        if ($ticket->status === "paid") {
            return redirect()
                ->route("tickets.index")
                ->with("info", "Ticket is already marked as paid.");
        }

        $data = $request->validate([
            "amount_paid" => "required|numeric|min:0",
            "payment_method" => "required|string|max:50",
            "reference_no" => "nullable|string|max:255",
        ]);

        // create a payment record
        $payment = Payment::create([
            "ticket_id" => $ticket->id,
            "amount_paid" => $data["amount_paid"],
            "payment_method" => $data["payment_method"],
            "reference_no" => $data["reference_no"] ?? null,
        ]);

        // update ticket status to paid
        $ticket->status = "paid";
        $ticket->save();

        return redirect()
            ->route("tickets.index")
            ->with("success", "Payment recorded and ticket marked as paid.");
    }

    public function fetchDriver($license)
    {
        $driver = Driver::where("driver_license_no", $license)->first();

        if ($driver) {
            return response()->json([
                "success" => true,
                "driver_name" => $driver->driver_name,
                "driver_address" => $driver->driver_address,
            ]);
        }

        return response()->json(["success" => false]);
    }

    public function getExistingViolations(Request $request)
    {
        $licenseNo = $request->input("license_no");
        $tickets = Ticket::whereHas("driver", function ($query) use (
            $licenseNo
        ) {
            $query->where("driver_license_no", $licenseNo);
        })->get();
        return response()->json($tickets);
    }
}

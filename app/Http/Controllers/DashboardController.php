<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Ticket;
use App\Models\Violation;
use App\Models\User;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        // Date range defaults
        $fromDate = $request->input(
            "from_date",
            Carbon::now()
                ->startOfMonth()
                ->format("Y-m-d")
        );
        $toDate = $request->input("to_date", Carbon::now()->format("Y-m-d"));

        $start = Carbon::parse($fromDate)->startOfDay();
        $end = Carbon::parse($toDate)->endOfDay();

        // Build base query
        $query = Ticket::whereBetween("issued_at", [$start, $end]);

        // Apply report type filters
        $reportType = $request->input("report_type");
        if ($reportType === "violations" && $request->filled("violation_id")) {
            $query->whereHas("violations", function ($q) use ($request) {
                $q->where("violations.id", $request->violation_id);
            });
        } elseif (
            $reportType === "employees" &&
            $request->filled("employee_id")
        ) {
            $query->where("user_id", $request->user_id);
        }

        // Stats
        $totalTickets = $query->count();
        $pendingTickets = (clone $query)->where("status", "pending")->count();
        $resolvedTickets = (clone $query)->where("status", "paid")->count();

        // Grouped data for charts
        $all = (clone $query)
            ->selectRaw("DATE(issued_at) as day, COUNT(*) as count")
            ->groupBy("day")
            ->orderBy("day")
            ->get();

        $pending = (clone $query)
            ->where("status", "pending")
            ->selectRaw("DATE(issued_at) as day, COUNT(*) as count")
            ->groupBy("day")
            ->orderBy("day")
            ->get();

        $resolved = (clone $query)
            ->where("status", "paid")
            ->selectRaw("DATE(issued_at) as day, COUNT(*) as count")
            ->groupBy("day")
            ->orderBy("day")
            ->get();

        // Collect all days
        $days = $all
            ->pluck("day")
            ->merge($pending->pluck("day"))
            ->merge($resolved->pluck("day"))
            ->unique()
            ->sort();

        $labels = $days
            ->map(fn($d) => Carbon::parse($d)->format("M d"))
            ->values();
        $allData = $days
            ->map(fn($d) => $all->firstWhere("day", $d)->count ?? 0)
            ->values();
        $pendingData = $days
            ->map(fn($d) => $pending->firstWhere("day", $d)->count ?? 0)
            ->values();
        $resolvedData = $days
            ->map(fn($d) => $resolved->firstWhere("day", $d)->count ?? 0)
            ->values();

        // Supporting data
        $violations = Violation::orderBy("name")->get();
        $employees = \App\Models\User::where("role", "employee")
            ->orderBy("name")
            ->get();

        return view(
            "dashboard",
            compact(
                "totalTickets",
                "pendingTickets",
                "resolvedTickets",
                "labels",
                "allData",
                "pendingData",
                "resolvedData",
                "fromDate",
                "toDate",
                "violations",
                "employees"
            )
        );
    }

    public function generate(Request $request)
    {
        $fromDate = $request->input(
            "from_date",
            Carbon::now()
                ->startOfMonth()
                ->format("Y-m-d")
        );
        $toDate = $request->input("to_date", Carbon::now()->format("Y-m-d"));

        $start = Carbon::parse($fromDate)->startOfDay();
        $end = Carbon::parse($toDate)->endOfDay();

        $violationId = $request->input("violation_id");
        $employeeId = $request->input("employee_id");

        $query = Ticket::whereBetween("issued_at", [$start, $end]);

        if ($violationId) {
            $query->whereHas("violations", function ($q) use ($violationId) {
                $q->where("violations.id", $violationId);
            });
        }

        if ($employeeId) {
            // ✅ filter by user_id (traffic enforcer who issued the ticket)
            $query->where("user_id", $employeeId);
        }

        // Counts
        $totalTickets = $query->count();
        $pendingTickets = (clone $query)->where("status", "pending")->count();
        $resolvedTickets = (clone $query)->where("status", "paid")->count();

        // Grouped data
        $all = (clone $query)
            ->selectRaw("DATE(issued_at) as day, COUNT(*) as count")
            ->groupBy("day")
            ->orderBy("day")
            ->get();

        $pending = (clone $query)
            ->where("status", "pending")
            ->selectRaw("DATE(issued_at) as day, COUNT(*) as count")
            ->groupBy("day")
            ->orderBy("day")
            ->get();

        $resolved = (clone $query)
            ->where("status", "paid")
            ->selectRaw("DATE(issued_at) as day, COUNT(*) as count")
            ->groupBy("day")
            ->orderBy("day")
            ->get();

        $days = $all
            ->pluck("day")
            ->merge($pending->pluck("day"))
            ->merge($resolved->pluck("day"))
            ->unique()
            ->sort();

        $labels = $days
            ->map(fn($d) => Carbon::parse($d)->format("M d"))
            ->values();
        $allData = $days
            ->map(fn($d) => $all->firstWhere("day", $d)->count ?? 0)
            ->values();
        $pendingData = $days
            ->map(fn($d) => $pending->firstWhere("day", $d)->count ?? 0)
            ->values();
        $resolvedData = $days
            ->map(fn($d) => $resolved->firstWhere("day", $d)->count ?? 0)
            ->values();

        $violations = Violation::orderBy("name")->get();

        // ✅ only traffic enforcers for dropdown
        $employees = User::where("role", "employee")
            ->orderBy("name")
            ->get();

        $reportType = $request->input("report_type");

        if ($reportType === "violations" && $request->filled("violation_id")) {
            $query->whereHas("violations", function ($q) use ($request) {
                $q->where("violations.id", $request->violation_id);
            });
        } elseif (
            $reportType === "employees" &&
            $request->filled("employee_id")
        ) {
            $query->where("user_id", $request->user_id);
        }

        return view(
            "dashboard",
            compact(
                "totalTickets",
                "pendingTickets",
                "resolvedTickets",
                "labels",
                "allData",
                "pendingData",
                "resolvedData",
                "fromDate",
                "toDate",
                "violations",
                "employees"
            )
        );
    }
}

<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Ticket;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
    // Get month range from request or default to current month
    $fromMonth = $request->input('from_month', Carbon::now()->format('Y-m'));
    $toMonth = $request->input('to_month', Carbon::now()->format('Y-m'));
    $start = Carbon::createFromFormat('Y-m', $fromMonth)->startOfMonth();
    $end = Carbon::createFromFormat('Y-m', $toMonth)->endOfMonth();

        $totalTickets = Ticket::whereBetween('issued_at', [$start, $end])->count();
        $pendingTickets = Ticket::where('status', 'pending')->whereBetween('issued_at', [$start, $end])->count();
        $resolvedTickets = Ticket::where('status', 'paid')->whereBetween('issued_at', [$start, $end])->count();

        // For chart: group by day in month for all, pending, resolved
        $days = collect();
        $all = Ticket::selectRaw('DATE(issued_at) as day, COUNT(*) as count')
            ->whereBetween('issued_at', [$start, $end])
            ->groupBy('day')
            ->orderBy('day')
            ->get();
        $pending = Ticket::selectRaw('DATE(issued_at) as day, COUNT(*) as count')
            ->where('status', 'pending')
            ->whereBetween('issued_at', [$start, $end])
            ->groupBy('day')
            ->orderBy('day')
            ->get();
        $resolved = Ticket::selectRaw('DATE(issued_at) as day, COUNT(*) as count')
            ->where('status', 'paid')
            ->whereBetween('issued_at', [$start, $end])
            ->groupBy('day')
            ->orderBy('day')
            ->get();

        // Collect all days
        $days = $all->pluck('day')->merge($pending->pluck('day'))->merge($resolved->pluck('day'))->unique()->sort();
        $labels = $days->map(function($d) { return Carbon::parse($d)->format('M d'); })->values();
        $allData = $days->map(function($d) use ($all) {
            $row = $all->firstWhere('day', $d);
            return $row ? $row->count : 0;
        })->values();
        $pendingData = $days->map(function($d) use ($pending) {
            $row = $pending->firstWhere('day', $d);
            return $row ? $row->count : 0;
        })->values();
        $resolvedData = $days->map(function($d) use ($resolved) {
            $row = $resolved->firstWhere('day', $d);
            return $row ? $row->count : 0;
        })->values();

    return view('dashboard', compact('totalTickets', 'pendingTickets', 'resolvedTickets', 'labels', 'allData', 'pendingData', 'resolvedData', 'fromMonth', 'toMonth'));
    }
}

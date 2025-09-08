<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ticket;

class PaymentController extends Controller
{
    public function history()
    {
        $tickets = Ticket::with(['latestPayment', 'latestPayment.ticket', 'user'])
            ->where('status', 'paid')
            ->get();
        $payments = $tickets->map(function($ticket) {
            $payment = $ticket->latestPayment;
            return [
                'name' => $ticket->driver_name ?? 'not specified',
                'method' => $payment && $payment->payment_method ? $payment->payment_method : 'not specified',
                'amount' => $payment && $payment->amount_paid ? $payment->amount_paid : 'not specified',
            ];
        });
        return view('payments.history', compact('payments'));
    }
}

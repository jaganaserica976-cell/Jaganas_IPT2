<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;

class DailyCollectionController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'date' => ['nullable', 'date'],
        ]);

        $date = $validated['date'] ?? null;

        $payments = collect();

        if ($date) {
            $payments = Payment::with([
                'paidPaymentSchedules.paymentSchedule.loan.debtor'
            ])
                ->whereDate('paid_at', $date)
                ->orderBy('paid_at')
                ->get();
        }

        return view('reports.daily-collection', [
            'payments' => $payments,
            'date' => $date,
        ]);
    }
}
<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FinanceController extends Controller
{
    public function index(Request $request): View
    {
        $query = Transaction::with(['user', 'course']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->from);
        }

        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->to);
        }

        $totalSuccess = Transaction::where('status', 'success')->sum('net_amount');
        $totalPending = Transaction::where('status', 'pending')->sum('net_amount');
        $totalDiscount = Transaction::where('status', 'success')->sum('discount_amount');
        $transactions = $query->latest()->paginate(20)->withQueryString();

        return view('admin.rekap_keuangan', compact(
            'totalSuccess',
            'totalPending',
            'totalDiscount',
            'transactions'
        ));
    }
}

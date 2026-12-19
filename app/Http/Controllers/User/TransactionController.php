<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $transactions = $user->transactions()->orderBy('created_at', 'desc')->get();

        return view('pages.transaction.index', compact('transactions'));
    }

    public function show($id)
    {
        $user = auth()->user();
        $transaction = $user->transactions()->with('course')->findOrFail($id);

        return view('pages.transaction.show', compact('transaction'));
    }
}

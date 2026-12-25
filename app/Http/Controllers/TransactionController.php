<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $userId = auth()->id();

        $query = Transaction::where('user_id', $userId);

        if ($request->filled('type') && in_array($request->type, ['income', 'expense'])) {
            $query->where('type', $request->type);
        }

        if ($request->filled('category') && $request->category !== 'all') {
            $query->where('category', $request->category);
        }

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%');
        }

        $transactions = $query->orderBy('transaction_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();

        $totalIncome = Transaction::where('user_id', $userId)
            ->where('type', 'income')
            ->sum('amount');

        $totalExpense = Transaction::where('user_id', $userId)
            ->where('type', 'expense')
            ->sum('amount');

        $balance = $totalIncome - $totalExpense;

        // Data untuk grafik pengeluaran per kategori
        $expenseByCategory = Transaction::where('user_id', $userId)
            ->where('type', 'expense')
            ->selectRaw('category, SUM(amount) as total')
            ->groupBy('category')
            ->pluck('total', 'category');

        $categories = [
            'Makanan & Minuman',
            'Kebutuhan Pribadi & Perlengkapan',
            'Transportasi',
            'Hiburan / Nongkrong',
            'Uang Saku',
            'Lainnya',
        ];

        return view('transactions.index', compact(
            'transactions',
            'totalIncome',
            'totalExpense',
            'balance',
            'expenseByCategory',
            'categories'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255', 'not_regex:/^[\s\-]+$/'],
            'type' => 'required|in:income,expense',
            'category' => 'required|string|max:100',
            'amount' => 'required|integer|min:1',
            'transaction_date' => 'required|date',
        ]);

        $validated['user_id'] = auth()->id();

        Transaction::create($validated);

        return redirect()->route('transactions.index')
            ->with('success', 'Catatan uang jajan berhasil ditambahkan!');
    }

    public function update(Request $request, Transaction $transaction)
    {
        abort_if($transaction->user_id !== auth()->id(), 403);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255', 'not_regex:/^[\s\-]+$/'],
            'type' => 'required|in:income,expense',
            'category' => 'required|string|max:100',
            'amount' => 'required|integer|min:1',
            'transaction_date' => 'required|date',
        ]);

        $transaction->update($validated);

        return redirect()->route('transactions.index')
            ->with('success', 'Catatan berhasil diperbarui!');
    }

    public function destroy(Transaction $transaction)
    {
        abort_if($transaction->user_id !== auth()->id(), 403);

        $transaction->delete();

        return redirect()->route('transactions.index')
            ->with('success', 'Catatan berhasil dihapus!');
    }
}
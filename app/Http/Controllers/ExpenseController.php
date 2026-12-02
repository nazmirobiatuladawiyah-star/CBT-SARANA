<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ExpenseController extends Controller
{
    public function index(Request $request): View
    {
        $validatedData = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
        ]);
        $search = trim($validatedData['search'] ?? '');

        $expensesQuery = Expense::query()
            ->orderByDesc('expense_date')
            ->orderByDesc('id');

        if ($search !== '') {
            $expensesQuery->where('description', 'like', '%' . $search . '%');
        }

        $expenses = $expensesQuery
            ->paginate(10)
            ->withQueryString();
        //jumlah total pengeluaran untuk ditampilkan di halaman index pengeluaran.
        $totalExpense = Expense::query()->sum('amount');

        return view('admin.expenses.index', compact('expenses', 'totalExpense', 'search'));
    }

    public function create(): View
    {
        return view('admin.expenses.create');
    }

    public function store(Request $request): RedirectResponse
    {
        Expense::create($this->validateExpenseData($request));

        return redirect()->route('admin.expenses.index')
            ->with('success', 'Pengeluaran berhasil ditambahkan.');
    }

    public function edit(Expense $expense): View
    {
        return view('admin.expenses.edit', compact('expense'));
    }

    public function update(Request $request, Expense $expense): RedirectResponse
    {
        $expense->update($this->validateExpenseData($request));

        return redirect()->route('admin.expenses.index')
            ->with('success', 'Pengeluaran berhasil diperbarui.');
    }

    public function destroy(Expense $expense): RedirectResponse
    {
        $expense->delete();

        return redirect()->route('admin.expenses.index')
            ->with('success', 'Pengeluaran berhasil dihapus.');
    }

    /**
     * @return array{expense_date: string, description: string, amount: string}
     */
    private function validateExpenseData(Request $request): array
    {
        return $request->validate([
            'expense_date' => ['required', 'date'],
            'description' => ['required', 'string', 'max:5000'],
            'amount' => ['required', 'numeric', 'decimal:0,2', 'gt:0', 'max:9999999999.99'],
        ]);
    }
}

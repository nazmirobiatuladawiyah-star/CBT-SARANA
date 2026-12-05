<?php

namespace App\Http\Controllers;

use App\Models\Income;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class IncomeController extends Controller
{
    public function index(Request $request): View
    {
        $search = $this->validatedSearch($request);
        $incomesQuery = $this->incomesQuery($search);

        $incomes = $incomesQuery
            ->paginate(10)
            ->withQueryString();
        $totalIncome = Income::query()->sum('amount');

        return view('admin.incomes.index', compact('incomes', 'totalIncome', 'search'));
    }

    public function create(): View
    {
        return view('admin.incomes.create');
    }

    public function store(Request $request): RedirectResponse
    {
        Income::create($this->validateIncomeData($request));

        return redirect()->route('admin.incomes.index')
            ->with('success', 'Pemasukan berhasil ditambahkan.');
    }

    public function edit(Income $income): View
    {
        return view('admin.incomes.edit', compact('income'));
    }

    public function update(Request $request, Income $income): RedirectResponse
    {
        $income->update($this->validateIncomeData($request));

        return redirect()->route('admin.incomes.index')
            ->with('success', 'Pemasukan berhasil diperbarui.');
    }

    public function destroy(Income $income): RedirectResponse
    {
        $income->delete();

        return redirect()->route('admin.incomes.index')
            ->with('success', 'Pemasukan berhasil dihapus.');
    }

    /**
     * @return array{income_date: string, description: string, amount: string, status: string}
     */
    private function validateIncomeData(Request $request): array
    {
        return $request->validate([
            'income_date' => ['required', 'date'],
            'description' => ['required', 'string', 'max:5000'],
            'amount' => ['required', 'numeric', 'decimal:0,2', 'gt:0', 'max:9999999999.99'],
            'status' => ['required', 'string', 'in:Berhasil,Pending,Gagal'],
        ]);
    }

    private function validatedSearch(Request $request): string
    {
        $validatedData = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
        ]);

        return trim($validatedData['search'] ?? '');
    }

    private function incomesQuery(string $search): Builder
    {
        return Income::query()
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where('description', 'like', '%' . $search . '%');
            })
            ->orderByDesc('income_date')
            ->orderByDesc('id');
    }
}

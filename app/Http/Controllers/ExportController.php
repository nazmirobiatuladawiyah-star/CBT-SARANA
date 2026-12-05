<?php

namespace App\Http\Controllers;

use App\Exports\IncomesExport;
use App\Models\Income;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ExportController extends Controller
{
    public function exportIncomes(Request $request): BinaryFileResponse
    {
        $validatedData = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
        ]);

        $search = trim($validatedData['search'] ?? '');
        $filename = 'laporan-pemasukan-' . now()->format('Ymd-His') . '.xlsx';

        return Excel::download(new IncomesExport($search), $filename);
    }

    public function exportIncome(Income $income): Response
    {
        $pdf = Pdf::loadView('admin.incomes.pdf', compact('income'))
            ->setPaper('a5', 'portrait');

        $filename = 'struk-pemasukan-' . $income->id . '-' . now()->format('Ymd-His') . '.pdf';

        return $pdf->download($filename);
    }
}

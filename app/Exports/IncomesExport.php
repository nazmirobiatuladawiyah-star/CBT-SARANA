<?php

namespace App\Exports;

use App\Models\Income;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class IncomesExport implements FromCollection, WithHeadings, WithMapping, WithCustomStartCell, WithStyles, ShouldAutoSize, WithEvents
{
    /** @var Collection<int, Income> */
    private Collection $incomes;

    private int $rowNumber = 0;

    public function __construct(private string $search = '')
    {
        $this->incomes = Income::query()
            ->when($this->search !== '', function ($query): void {
                $query->where('description', 'like', '%' . $this->search . '%');
            })
            ->orderByDesc('income_date')
            ->orderByDesc('id')
            ->get();
    }

    public function collection(): Collection
    {
        return $this->incomes;
    }

    public function startCell(): string
    {
        return 'A5';
    }

    public function headings(): array
    {
        return ['No', 'Tanggal', 'Keterangan', 'Jumlah', 'Status'];
    }

    /**
     * @param  Income  $income
     */
    public function map($income): array
    {
        $this->rowNumber++;

        return [
            $this->rowNumber,
            $income->income_date->format('d/m/Y'),
            $income->description,
            (float) $income->amount,
            $income->status ?? 'Berhasil',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            5 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '2563EB'],
                ],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            ],
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event): void {
                $sheet = $event->sheet->getDelegate();
                $total = (float) $this->incomes->sum('amount');
                $lastRow = 5 + max($this->incomes->count(), 1);

                $sheet->setCellValue('A1', 'LAPORAN PEMASUKAN SARANA');
                $sheet->mergeCells('A1:E1');
                $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
                $sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

                $sheet->setCellValue('A2', 'Tanggal cetak: ' . now()->format('d/m/Y H:i'));
                $sheet->mergeCells('A2:E2');

                $sheet->setCellValue('A3', 'Jumlah pemasukan: Rp ' . number_format($total, 2, ',', '.'));
                $sheet->mergeCells('A3:E3');
                $sheet->getStyle('A3')->getFont()->setBold(true);

                $sheet->getStyle('A5:E' . $lastRow)->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
                $sheet->getStyle('D6:D' . $lastRow)->getNumberFormat()->setFormatCode('#,##0.00');
                $sheet->getStyle('A6:A' . $lastRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('E6:E' . $lastRow)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            },
        ];
    }
}

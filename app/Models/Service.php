<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/**
 * Mewakili layanan yang ditawarkan aplikasi, termasuk harga dan status layanan.
 */
#[Fillable([ 'service_name', 'description', 'price', 'status' ])]
class Service extends Model
{
    public const SERVICE_TYPES = ['Mas Den', 'Fotokopian', 'Cukur Rambut'];

    /**
     * @var array<string, array<int, string>>
     */
    public const STATUS_OPTIONS = [
        'Mas Den' => ['Buka', 'Istirahat', 'Sholat', 'Tutup'],
        'Fotokopian' => ['Buka - Melayani', 'Buka - Kosong', 'Tutup - Kosong'],
        'Cukur Rambut' => ['Buka - Melayani', 'Buka - Kosong', 'Tutup - Kosong'],
    ];

    /**
     * @var array<string, array<int, string>>
     */
    public const FORM_STATUS_OPTIONS = [
        'Mas Den' => ['Buka', 'Istirahat', 'Sholat', 'Tutup'],
        'Fotokopian,Cukur Rambut' => ['Buka - Melayani', 'Buka - Kosong', 'Tutup - Kosong'],
    ];

    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            'Buka', 'Buka - Melayani' => 'bg-success-subtle text-success-emphasis',
            'Istirahat', 'Sholat', 'Buka - Kosong' => 'bg-warning-subtle text-warning-emphasis',
            'Tutup', 'Tutup - Kosong' => 'bg-secondary-subtle text-secondary-emphasis',
            default => 'bg-light text-secondary',
        };
    }
}

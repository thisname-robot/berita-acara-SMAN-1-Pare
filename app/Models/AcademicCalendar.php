<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class AcademicCalendar extends Model
{
    protected $fillable = [
        'title',
        'description',
        'start_date',
        'end_date',
        'academic_year',
        'semester',
        'category',
        'color_code',
        'is_highlight',
    ];

    protected $casts = [
        'start_date'   => 'date',
        'end_date'     => 'date',
        'is_highlight' => 'boolean',
    ];

    // Label Kategori Rapi
    public function getCategoryLabelAttribute(): string
    {
        return match ($this->category) {
            'ujian'    => 'Ujian / Asesmen',
            'libur'    => 'Hari Libur',
            'kegiatan' => 'Kegiatan Sekolah',
            'ppdb'     => 'SPMB / PPDB',
            'rapor'    => 'Pembagian Rapor',
            default    => 'Agenda Akademik',
        };
    }

    // Format Rentang Tanggal Otomatis
    public function getFormattedDateAttribute(): string
    {
        if (!$this->end_date || $this->start_date->equalTo($this->end_date)) {
            return $this->start_date->translatedFormat('d F Y');
        }

        if ($this->start_date->month === $this->end_date->month && $this->start_date->year === $this->end_date->year) {
            return $this->start_date->format('d') . ' – ' . $this->end_date->translatedFormat('d F Y');
        }

        return $this->start_date->translatedFormat('d M Y') . ' – ' . $this->end_date->translatedFormat('d M Y');
    }

    // Status Real-time Kegiatan
    public function getStatusBadgeAttribute(): array
    {
        $today = Carbon::today();
        $end = $this->end_date ?? $this->start_date;

        if ($today->between($this->start_date, $end)) {
            return ['label' => 'Berlangsung', 'class' => 'bg-[#ECFDF5] text-[#047857]'];
        }
        if ($this->start_date->isFuture()) {
            return ['label' => 'Akan Datang', 'class' => 'bg-secondary-container text-on-secondary-container'];
        }
        return ['label' => 'Selesai', 'class' => 'bg-surface-container-high text-on-surface-variant'];
    }
}

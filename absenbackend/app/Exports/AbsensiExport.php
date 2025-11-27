<?php

namespace App\Exports;

use App\Models\Absensi;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\Exportable;

class AbsensiExport implements FromQuery, WithHeadings, WithMapping
{
    use Exportable;

    protected $filters = [];

    public function __construct(array $filters = [])
    {
        $this->filters = $filters;
    }

    public function query()
    {
        $query = Absensi::query();

        if (!empty($this->filters['start_date'])) {
            $query->whereDate('tanggal', '>=', $this->filters['start_date']);
        }
        if (!empty($this->filters['end_date'])) {
            $query->whereDate('tanggal', '<=', $this->filters['end_date']);
        }
        if (!empty($this->filters['search'])) {
            $search = $this->filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('nama_guru', 'like', "%{$search}%")
                  ->orWhere('kelas', 'like', "%{$search}%")
                  ->orWhere('alasan', 'like', "%{$search}%");
            });
        }
        if (!empty($this->filters['tingkat']) && $this->filters['tingkat'] !== 'all') {
            $query->where('tingkat', $this->filters['tingkat']);
        }
        if (!empty($this->filters['jurusan']) && $this->filters['jurusan'] !== 'all') {
            $query->where('jurusan', $this->filters['jurusan']);
        }

        return $query->orderBy('tanggal', 'desc');
    }

    public function map($absensi): array
    {
        return [
            $absensi->id,
            $absensi->user_id,
            $absensi->nama_guru,
            $absensi->kelas,
            $absensi->kode_kelas,
            $absensi->tanggal,
            $absensi->jam_mengajar,
            $absensi->alasan,
            $absensi->jurusan,
            $absensi->tingkat,
            $absensi->tingkat_romawi,
            $absensi->created_at,
            $absensi->updated_at,
        ];
    }

    public function headings(): array
    {
        return [
            'ID', 'User ID', 'Nama Guru', 'Kelas', 'Kode Kelas', 'Tanggal', 'Jam Mengajar', 'Alasan', 'Jurusan', 'Tingkat', 'Tingkat Romawi', 'Created At', 'Updated At'
        ];
    }
}

<?php

namespace App\Exports;

use App\Models\Mahasiswa;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class MahasiswaExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Mahasiswa::all();
    }

    public function headings(): array
    {
        return [
            'No',
            'NIM',
            'Nama',
            'Email',
        ];
    }

    public function map($mahasiswa): array
    {
        static $i = 1;
        return [
            $i++,
            $mahasiswa->nim,
            $mahasiswa->nama,
            $mahasiswa->email,
        ];
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    use HasFactory;

    /**
     * Nama tabel yang digunakan model ini.
     * (Opsional — hanya jika nama tabel tidak jamak dari nama model)
     */
    protected $table = 'mahasiswas';

    /**
     * Primary key untuk tabel.
     * (Opsional, tambahkan jika bukan 'id')
     */
    protected $primaryKey = 'id';

    /**
     * Kolom yang boleh diisi secara mass-assignment.
     */
    protected $fillable = [
        'nama',
        'nim',
        'email',
    ];

    /**
     * Jika kamu ingin menonaktifkan timestamps (created_at & updated_at)
     * ubah menjadi false. Default: true.
     */
    public $timestamps = true;

    /**
     * Contoh accessor (otomatis format nama menjadi huruf kapital di awal kata).
     */
    public function getNamaAttribute($value)
    {
        return ucwords(strtolower($value));
    }

    /**
     * Contoh s
     * cope query — misalnya untuk mencari berdasarkan nama.
     */
    public function scopeCariNama($query, $keyword)
    {
        return $query->where('nama', 'like', "%{$keyword}%");
    }
}

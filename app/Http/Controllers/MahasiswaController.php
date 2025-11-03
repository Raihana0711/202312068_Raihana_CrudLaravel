<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use PDF;
use App\Exports\MahasiswaExport;
use Maatwebsite\Excel\Facades\Excel;

class MahasiswaController extends Controller
{
    public function index(Request $request)
    {
        // Ambil value pencarian
        $search = $request->input('search');

        // Query + fitur pencarian + pagination
        $mahasiswa = Mahasiswa::when($search, function($query) use ($search) {
                $query->where('nama', 'like', "%{$search}%")
                      ->orWhere('nim', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
            })
            ->paginate(5); // tampilkan 5 data per halaman

        // agar keyword tidak hilang saat pindah halaman
        $mahasiswa->appends(['search' => $search]);

        return view('mahasiswa.index', compact('mahasiswa', 'search'));
    }

    // ✅ Fitur Pencarian (jika dipanggil route khusus)
    public function search(Request $request)
    {
        $search = $request->input('search');

        $mahasiswa = Mahasiswa::where('nama', 'like', "%{$search}%")
            ->orWhere('nim', 'like', "%{$search}%")
            ->orWhere('email', 'like', "%{$search}%")
            ->paginate(5);

        $mahasiswa->appends(['search' => $search]);

        return view('mahasiswa.index', compact('mahasiswa', 'search'));
    }

    public function create()
    {
        return view('mahasiswa.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nim'   => 'required|string|unique:mahasiswas,nim',
            'email' => 'required|email|unique:mahasiswas,email',
        ]);

        Mahasiswa::create($request->all());

        return redirect()->route('mahasiswa.index')->with('success', 'Mahasiswa berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        return view('mahasiswa.form', compact('mahasiswa'));
    }

    public function update(Request $request, $id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);

        $request->validate([
            'nama'  => 'required|string|max:255',
            'nim'   => 'required|string|unique:mahasiswas,nim,' . $id,
            'email' => 'required|email|unique:mahasiswas,email,' . $id,
        ]);

        $mahasiswa->update($request->all());

        return redirect()->route('mahasiswa.index')->with('success', 'Mahasiswa berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        $mahasiswa->delete();

        return redirect()->route('mahasiswa.index')->with('success', 'Mahasiswa berhasil dihapus!');
    }

    public function cetakPdf()
    {
        $mahasiswa = Mahasiswa::all();
        $pdf = PDF::loadView('mahasiswa.pdf', compact('mahasiswa'));
        return $pdf->download('daftar_mahasiswa.pdf');
    }

    public function exportExcel()
    {
        return Excel::download(new MahasiswaExport, 'daftar_mahasiswa.xlsx');
    }
}

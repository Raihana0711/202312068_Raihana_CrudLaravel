<!DOCTYPE html> 
<html>
<head>
    <title>Daftar Mahasiswa</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">

    {{-- Notifikasi sukses --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 text-primary"><i class="bi bi-clipboard"></i> Daftar Mahasiswa</h1>
        <div class="d-flex gap-2">
            <a href="{{ route('mahasiswa.cetak.pdf') }}" class="btn btn-danger">
                <i class="bi bi-file-earmark-pdf-fill"></i> Cetak PDF
            </a>

            <a href="{{ route('mahasiswa.export.excel') }}" class="btn btn-success">
                <i class="bi bi-file-earmark-excel-fill"></i> Export Excel
            </a>

            <a href="{{ route('mahasiswa.create') }}" class="btn btn-primary">
                <i class="bi bi-plus-circle"></i> Tambah Mahasiswa
            </a>
        </div>
    </div>

    {{-- ✅ FORM SEARCH (UPDATED untuk pakai route index) --}}
    <form action="{{ route('mahasiswa.index') }}" method="GET" class="d-flex mb-3">
        <input type="text" name="search" 
               class="form-control me-2" 
               placeholder="Cari nama / NIM / email..."
               value="{{ isset($search) ? $search : '' }}">
        <button class="btn btn-primary" type="submit">
            <i class="bi bi-search"></i> Cari
        </button>

        @if(isset($search) && $search != '')
        <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary ms-2">
            Reset
        </a>
        @endif
    </form>
    {{-- 🟩 END SEARCH FORM --}}

    <div class="card shadow-sm">
        <div class="card-body">
            <table class="table table-striped table-bordered align-middle">
                <thead class="table-dark text-center">
                    <tr>
                        <th>Nama</th>
                        <th>NIM</th>
                        <th>Email</th>
                        <th width="160">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($mahasiswa as $m)
                    <tr>
                        <td>{{ $m->nama }}</td>
                        <td>{{ $m->nim }}</td>
                        <td>{{ $m->email }}</td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">
                                <a href="{{ route('mahasiswa.edit', $m->id) }}" class="btn btn-warning btn-sm">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>

                                <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#hapusModal{{ $m->id }}">
                                    <i class="bi bi-trash"></i> Hapus
                                </button>
                            </div>

                            <div class="modal fade" id="hapusModal{{ $m->id }}" tabindex="-1" aria-labelledby="hapusModalLabel{{ $m->id }}" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header bg-danger text-white">
                                            <h5 class="modal-title" id="hapusModalLabel{{ $m->id }}">
                                                Konfirmasi Hapus
                                            </h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <div class="modal-body">
                                            Yakin ingin menghapus <strong>{{ $m->nama }}</strong> (NIM: {{ $m->nim }})?
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                            <form action="{{ route('mahasiswa.destroy', $m->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger">Hapus</button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted">Belum ada data mahasiswa.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>

            {{-- ✅ Pagination (tetap membawa kata pencarian) --}}
            <div class="d-flex justify-content-center mt-3">
                {{ $mahasiswa->appends(['search' => request('search')])->links() }}
            </div>

        </div>
    </div>
</div>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

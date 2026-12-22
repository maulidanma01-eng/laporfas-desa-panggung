<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Laporan Pengaduan - Desa Panggung</title>
    <style>
        body { font-family: "Times New Roman", Times, serif; color: #111827; margin: 1.5rem; }
        .kop { text-align: center; border-bottom: 3px double #111827; padding-bottom: 0.75rem; margin-bottom: 1.25rem; }
        .kop h1 { font-size: 1.25rem; margin: 0 0 0.2rem; text-transform: uppercase; }
        .kop p { margin: 0; font-size: 0.9rem; }
        .actions { margin-bottom: 1rem; display: flex; gap: 0.5rem; }
        .btn { padding: 0.45rem 0.9rem; border: 1px solid #cbd5e1; background: #0f766e; color: #fff; border-radius: 0.35rem; cursor: pointer; text-decoration: none; font-family: system-ui, sans-serif; font-size: 0.875rem; }
        .btn-secondary { background: #e2e8f0; color: #0f172a; }
        table { width: 100%; border-collapse: collapse; font-size: 0.85rem; }
        th, td { border: 1px solid #334155; padding: 0.45rem 0.55rem; text-align: left; vertical-align: top; }
        th { background: #f1f5f9; }
        .meta { font-size: 0.875rem; margin-bottom: 0.75rem; }
        @media print {
            .actions { display: none; }
            body { margin: 0.5rem; }
        }
    </style>
</head>
<body>
    <div class="actions">
        <button type="button" class="btn" onclick="window.print()">Cetak / Simpan PDF</button>
        <a href="{{ route('laporan.index', $filters) }}" class="btn btn-secondary">Kembali</a>
    </div>

    <div class="kop">
        <h1>Pemerintah Desa Panggung</h1>
        <p>Laporan Rekapitulasi Pengaduan &amp; Monitoring Kerusakan Fasilitas Umum</p>
    </div>

    <div class="meta">
        <strong>Tanggal Cetak:</strong> {{ now()->format('d/m/Y H:i') }} |
        <strong>Total Data:</strong> {{ $pengaduans->count() }} laporan
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Tiket</th>
                <th>Tanggal</th>
                <th>Pelapor</th>
                <th>Wilayah</th>
                <th>Jenis Fasilitas</th>
                <th>Keparahan</th>
                <th>Status</th>
                <th>Deskripsi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($pengaduans as $idx => $item)
                <tr>
                    <td>{{ $idx + 1 }}</td>
                    <td>{{ $item->kode_tiket }}</td>
                    <td>{{ $item->created_at->format('d/m/Y') }}</td>
                    <td>{{ $item->nama_pelapor }}</td>
                    <td>{{ $item->rt->dusun->nama_dusun ?? '-' }} / RT {{ $item->rt->nomor_rt ?? '-' }}</td>
                    <td>{{ $item->jenisFasilitas->nama_jenis ?? '-' }}</td>
                    <td>{{ $item->keparahanLabel() }}</td>
                    <td>{{ $item->statusLabel() }}</td>
                    <td>{{ $item->deskripsi }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" style="text-align: center;">Tidak ada data laporan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>

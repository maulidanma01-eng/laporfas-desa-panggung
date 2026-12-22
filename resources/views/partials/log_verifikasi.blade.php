<div class="card card-flush">
    <div class="card-header">
        <h2>Riwayat Log Verifikasi &amp; Penanganan</h2>
    </div>

    @if ($pengaduan->logVerifikasis->isEmpty())
        <div style="padding: 1rem 1.35rem;">
            <p style="margin: 0; color: #52635A; font-size: 0.9rem;">
                Belum ada catatan verifikasi. Laporan saat ini berstatus
                <span class="badge badge-{{ $pengaduan->status }}">{{ $pengaduan->statusLabel() }}</span>.
            </p>
        </div>
    @else
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>Verifikator</th>
                        <th>Role</th>
                        <th>Aksi</th>
                        <th>Catatan</th>
                        <th>Foto Bukti</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pengaduan->logVerifikasis as $log)
                        <tr>
                            <td class="tabular">{{ $log->created_at?->format('d/m/Y H:i') }}</td>
                            <td>{{ $log->user->name ?? '-' }}</td>
                            <td><span class="badge badge-active">{{ strtoupper($log->role_verifikator) }}</span></td>
                            <td><strong>{{ $log->aksiLabel() }}</strong></td>
                            <td>{{ $log->catatan }}</td>
                            <td>
                                @if ($log->foto_bukti)
                                    <a href="{{ asset('storage/' . $log->foto_bukti) }}" target="_blank" class="btn btn-secondary btn-sm">Lihat Bukti</a>
                                @else
                                    <small style="color: #94a3b8;">-</small>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>

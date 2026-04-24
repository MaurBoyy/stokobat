<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Kartu Stok - {{ $obat->nama }}</title>
        <style>
            body { font-family: Arial, Helvetica, sans-serif; margin: 24px; color: #0f172a; }
            .header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 18px; }
            .title { font-size: 24px; font-weight: 700; margin: 0; }
            .muted { color: #475569; font-size: 12px; margin-top: 4px; }
            table { width: 100%; border-collapse: collapse; margin-top: 12px; }
            th, td { border: 1px solid #cbd5e1; padding: 8px; font-size: 12px; text-align: left; }
            th { background: #f1f5f9; }
            .badge { padding: 2px 8px; border-radius: 999px; font-size: 11px; font-weight: 700; }
            .masuk { background: #dcfce7; color: #166534; }
            .keluar { background: #fef3c7; color: #92400e; }
            .no-print { margin-bottom: 14px; }
            @media print { .no-print { display: none; } body { margin: 0; } }
        </style>
    </head>
    <body>
        <div class="no-print">
            <button onclick="window.print()">Cetak</button>
        </div>

        <div class="header">
            <div>
                <h1 class="title">Kartu Stok Obat</h1>
                <p class="muted">Tanggal cetak: {{ $tanggalCetak }}</p>
            </div>
            <div>
                <p class="muted">Kode: <strong>{{ $obat->kode }}</strong></p>
                <p class="muted">Nama: <strong>{{ $obat->nama }}</strong></p>
                <p class="muted">Kategori: <strong>{{ $obat->category?->nama ?? '-' }}</strong></p>
                <p class="muted">Stok Saat Ini: <strong>{{ $obat->stok }} {{ $obat->satuan?->nama ?? '-' }}</strong></p>
            </div>
        </div>

        <p class="muted">Filter tanggal: {{ $filters['tanggal_awal'] ?: '-' }} s/d {{ $filters['tanggal_akhir'] ?: '-' }}</p>

        <table>
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Tipe</th>
                    <th>Jumlah</th>
                    <th>Supplier</th>
                    <th>Batch Code</th>
                    <th>Catatan</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($mutasiStoks as $mutasi)
                    <tr>
                        <td>{{ $mutasi->created_at->format('d-m-Y H:i') }}</td>
                        <td>
                            <span class="badge {{ $mutasi->tipe === 'masuk' ? 'masuk' : 'keluar' }}">{{ strtoupper($mutasi->tipe) }}</span>
                        </td>
                        <td>{{ $mutasi->jumlah }}</td>
                        <td>{{ $mutasi->supplier?->nama ?? '-' }}</td>
                        <td>{{ $mutasi->batch_code ?: '-' }}</td>
                        <td>{{ $mutasi->catatan ?: '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; color: #64748b;">Belum ada mutasi stok.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </body>
</html>

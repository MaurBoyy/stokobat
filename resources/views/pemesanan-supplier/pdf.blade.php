<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Pemesanan Supplier (PDF)</title>
        <style>
            body { font-family: Arial, Helvetica, sans-serif; margin: 24px; color: #0f172a; }
            .header { margin-bottom: 16px; }
            .title { margin: 0; font-size: 22px; font-weight: 700; }
            .meta { color: #475569; font-size: 12px; margin-top: 4px; }
            table { width: 100%; border-collapse: collapse; margin-top: 12px; }
            th, td { border: 1px solid #cbd5e1; padding: 8px; font-size: 12px; text-align: left; vertical-align: top; }
            th { background: #f1f5f9; }
            .badge { padding: 2px 8px; border-radius: 999px; font-size: 11px; font-weight: 700; display: inline-block; }
            .diajukan { background: #e2e8f0; color: #334155; }
            .diproses { background: #fef3c7; color: #92400e; }
            .diterima { background: #dcfce7; color: #166534; }
            .dibatalkan { background: #ffe4e6; color: #9f1239; }
            .no-print { margin-bottom: 14px; }
            @media print { .no-print { display: none; } body { margin: 0; } }
        </style>
    </head>
    <body>
        <div class="no-print">
            <button onclick="window.print()">Cetak / Simpan PDF</button>
        </div>

        <div class="header">
            <h1 class="title">Laporan Pemesanan Supplier</h1>
            <p class="meta">Tanggal cetak: {{ $tanggalCetak }}</p>
            <p class="meta">Filter: {{ $filters['tanggal_awal'] ?: '-' }} s/d {{ $filters['tanggal_akhir'] ?: '-' }}, status {{ $statusOptions[$filters['status']] ?? 'semua' }}</p>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Tanggal Pesan</th>
                    <th>Supplier</th>
                    <th>Obat</th>
                    <th>Jumlah</th>
                    <th>Status</th>
                    <th>Catatan</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pemesananSuppliers as $item)
                    <tr>
                        <td>{{ $item->tanggal_pesan?->format('d-m-Y') ?? '-' }}</td>
                        <td>{{ $item->supplier?->nama ?? '-' }}</td>
                        <td>{{ $item->obat?->nama ?? '-' }}</td>
                        <td>{{ $item->jumlah }} {{ $item->obat?->satuan?->nama ?? '' }}</td>
                        <td>
                            <span class="badge {{ $item->status }}">{{ $statusOptions[$item->status] ?? ucfirst($item->status) }}</span>
                        </td>
                        <td>{{ $item->catatan ?: '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" style="text-align: center; color: #64748b;">Data pemesanan supplier tidak ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </body>
</html>

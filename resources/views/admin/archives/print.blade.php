<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Data Arsip - {{ date('d M Y') }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        .header h1 {
            margin: 0;
            font-size: 18px;
            text-transform: uppercase;
        }
        .header p {
            margin: 5px 0 0;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #333;
            padding: 6px 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
            font-weight: bold;
            text-align: center;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .footer {
            margin-top: 30px;
            text-align: right;
        }
        @media print {
            .no-print { display: none; }
            body { margin: 0; }
        }
    </style>
</head>
<body onload="window.print()">

    <div class="no-print" style="margin-bottom: 20px; text-align: center;">
        <button onclick="window.print()" style="padding: 10px 20px; cursor: pointer; background: #00b7ff; color: white; border: none; border-radius: 5px;">Cetak Laporan / Save as PDF</button>
        <button onclick="window.close()" style="padding: 10px 20px; cursor: pointer; background: #666; color: white; border: none; border-radius: 5px; margin-left: 10px;">Tutup</button>
    </div>

    <div class="header">
        <h1>Laporan Data Arsip Surat</h1>
        <p>Pemerintah Desa Wanayasa</p>
        <p>Dicetak pada: {{ date('d F Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="15%">Kode Arsip</th>
                <th width="25%">Judul / Perihal</th>
                <th width="15%">Kategori</th>
                <th width="15%">Asal/Tujuan</th>
                <th width="10%">Tanggal</th>
                <th width="10%">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($archives as $index => $archive)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $archive->archive_code }}</td>
                    <td>
                        <strong>{{ $archive->title }}</strong><br>
                        <small>{{ Str::limit($archive->description, 50) }}</small>
                    </td>
                    <td class="text-center">{{ $archive->category->name ?? '-' }}</td>
                    <td>
                        @if($archive->sender)<div style="font-size: 11px;">Dari: {{ $archive->sender }}</div>@endif
                        @if($archive->recipient)<div style="font-size: 11px;">Kepada: {{ $archive->recipient }}</div>@endif
                    </td>
                    <td class="text-center">{{ \Carbon\Carbon::parse($archive->date_issued)->format('d/m/Y') }}</td>
                    <td class="text-center">{{ strtoupper($archive->visibility) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Tidak ada data arsip.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Laporan ini dicetak otomatis oleh sistem.</p>
    </div>

</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Nilai Tugas - {{ $assignment->title }}</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 12px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 25px;
            border-bottom: 2px solid #2c3e50;
            padding-bottom: 15px;
        }
        .header h1 {
            margin: 0 0 5px 0;
            font-size: 20px;
            color: #2c3e50;
            text-transform: uppercase;
        }
        .header p {
            margin: 2px 0;
            font-size: 13px;
            color: #555;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #bdc3c7;
            padding: 8px 10px;
        }
        th {
            background-color: #34495e;
            color: #fff;
            font-weight: bold;
            font-size: 11px;
            text-align: left;
            text-transform: uppercase;
        }
        .text-center { text-align: center; }
        .bg-green { background-color: #d4edda; color: #155724; }
        .bg-yellow { background-color: #fff3cd; color: #856404; }
        .bg-red { background-color: #f8d7da; color: #721c24; }
        .bg-gray { background-color: #e2e3e5; color: #383d41; }
        .bold { font-weight: bold; }
        .badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 10px;
            font-weight: bold;
            display: inline-block;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>REKAPITULASI NILAI TUGAS</h1>
        <p>Kelas: <strong>{{ $courseClass->title }}</strong></p>
        <p>Judul Tugas: <strong>{{ $assignment->title }}</strong></p>
        <p>Tanggal Cetak: {{ \Carbon\Carbon::now()->format('d M Y, H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%" class="text-center">NO</th>
                <th width="15%">NIP</th>
                <th width="30%">NAMA PESERTA</th>
                <th width="20%" class="text-center">STATUS KUMPUL</th>
                <th width="15%" class="text-center">KETERANGAN</th>
                <th width="15%" class="text-center">NILAI</th>
            </tr>
        </thead>
        <tbody>
            @php $no = 1; @endphp
            @forelse($gradingData as $data)
                <tr>
                    <td class="text-center">{{ $no++ }}</td>
                    <td>{{ $data['nip'] ?? '-' }}</td>
                    <td class="bold">{{ $data['name'] }}</td>

                    <td class="text-center">
                        @if($data['has_submitted'])
                            <span class="badge bg-green">SUDAH KUMPUL</span>
                        @else
                            <span class="badge bg-gray">BELUM KUMPUL</span>
                        @endif
                    </td>

                    <td class="text-center">
                        @if($data['has_submitted'])
                            @if($data['is_late'])
                                <span class="badge bg-red">TERLAMBAT</span>
                            @else
                                <span class="badge bg-green">TEPAT WAKTU</span>
                            @endif
                        @else
                            -
                        @endif
                    </td>

                    <td class="text-center bold" style="font-size: 14px;">
                        @if($data['has_submitted'])
                            {{ $data['score'] !== null ? $data['score'] : '0 (Belum)' }}
                        @else
                            0
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Belum ada data peserta.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>

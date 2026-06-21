<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Kehadiran - {{ $courseClass->title }}</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 11px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #2c3e50;
            padding-bottom: 10px;
        }
        .header h1 {
            margin: 0 0 5px 0;
            font-size: 18px;
            color: #2c3e50;
            text-transform: uppercase;
        }
        .header p {
            margin: 0;
            font-size: 12px;
            color: #555;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        th, td {
            border: 1px solid #bdc3c7;
            padding: 6px 8px;
            text-align: center;
        }
        th {
            background-color: #34495e;
            color: #fff;
            font-weight: bold;
            font-size: 10px;
        }
        .text-left { text-align: left; }
        .bg-green { background-color: #d4edda; color: #155724; }
        .bg-yellow { background-color: #fff3cd; color: #856404; }
        .bg-red { background-color: #f8d7da; color: #721c24; }
        .bold { font-weight: bold; }
        .badge {
            padding: 3px 6px;
            border-radius: 4px;
            font-size: 9px;
            font-weight: bold;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>REKAPITULASI PRESENSI KELAS</h1>
        <p>Kelas: <strong>{{ $courseClass->title }}</strong> | Total Sesi: <strong>{{ $totalSessions }}</strong> | Tanggal Cetak: {{ \Carbon\Carbon::now()->format('d M Y, H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="3%">NO</th>
                <th width="15%" class="text-left">NIP / IDENTITAS</th>
                <th width="20%" class="text-left">NAMA LENGKAP</th>

                @foreach($attendances as $idx => $session)
                    <th>S-{{ $idx + 1 }}<br><span style="font-size:8px; font-weight:normal;">{{ \Carbon\Carbon::parse($session->open_time)->format('d/m') }}</span></th>
                @endforeach

                <th width="8%">TOTAL</th>
                <th width="8%">PERSEN (%)</th>
                <th width="12%">STATUS</th>
            </tr>
        </thead>
        <tbody>
            @forelse($recapData as $index => $data)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td class="text-left">{{ $data['nip'] ?? '-' }}</td>
                    <td class="text-left bold">{{ $data['name'] }}</td>

                    @foreach($attendances as $session)
                        @if(isset($data['session_details'][$session->id]) && $data['session_details'][$session->id])
                            <td style="color: #27ae60; font-weight:bold;">v</td> @else
                            <td style="color: #e74c3c;">-</td> @endif
                    @endforeach

                    <td class="bold">{{ $data['attended_count'] }}</td>
                    <td class="bold">{{ $data['percentage'] }}%</td>

                    <td>
                        @if($data['percentage'] == 100)
                            <span class="badge bg-green">HADIR PENUH</span>
                        @elseif($data['percentage'] > 0)
                            <span class="badge bg-yellow">SEBAGIAN</span>
                        @else
                            <span class="badge bg-red">TIDAK HADIR</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="{{ 6 + count($attendances) }}">Belum ada data peserta yang terdaftar atau lulus di program ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>

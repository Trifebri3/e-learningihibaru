<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Detail Presensi - {{ $attendance->title }}</title>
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
        .info-table {
            width: 100%;
            margin-bottom: 20px;
            border: none;
        }
        .info-table td {
            border: none;
            text-align: left;
            padding: 4px 0;
            font-size: 11px;
        }
        .info-table td.label {
            font-weight: bold;
            width: 15%;
            color: #555;
        }
        .info-table td.value {
            width: 35%;
        }
        .stats-box {
            background-color: #f8f9fa;
            border: 1px solid #e9ecef;
            border-radius: 6px;
            padding: 10px;
            margin-bottom: 20px;
            text-align: center;
        }
        .stats-box span {
            margin: 0 15px;
            font-size: 11px;
            font-weight: bold;
        }
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        table.data-table th, table.data-table td {
            border: 1px solid #bdc3c7;
            padding: 6px 8px;
            text-align: left;
            vertical-align: top;
        }
        table.data-table th {
            background-color: #34495e;
            color: #fff;
            font-weight: bold;
            font-size: 10px;
            text-align: left;
        }
        table.data-table th.center, table.data-table td.center {
            text-align: center;
        }
        .bg-green { background-color: #d4edda; color: #155724; }
        .bg-red { background-color: #f8d7da; color: #721c24; }
        .bold { font-weight: bold; }
        .badge {
            padding: 2px 5px;
            border-radius: 4px;
            font-size: 9px;
            font-weight: bold;
        }
        .response-container {
            margin-top: 4px;
            padding: 4px 6px;
            background-color: #f8f9fa;
            border: 1px solid #e9ecef;
            border-radius: 4px;
        }
        .response-item {
            margin-bottom: 4px;
        }
        .response-item:last-child {
            margin-bottom: 0;
        }
        .question {
            font-weight: bold;
            color: #495057;
            font-size: 9px;
        }
        .answer {
            color: #212529;
            margin-top: 1px;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>LAPORAN KEHADIRAN SESI</h1>
        <p>Kelas: <strong>{{ $courseClass->title }}</strong></p>
    </div>

    @php
        $totalUsers = $participantsData->count();
        $presentCount = $participantsData->filter(fn($p) => $p->record)->count();
        $absentCount = $totalUsers - $presentCount;
        $pct = $totalUsers > 0 ? round(($presentCount / $totalUsers) * 100, 1) : 0;
    @endphp

    <table class="info-table">
        <tr>
            <td class="label">Nama Sesi:</td>
            <td class="value bold">{{ $attendance->title }}</td>
            <td class="label">Jadwal Dibuka:</td>
            <td class="value">{{ $attendance->open_time->format('d M Y, H:i') }} WIB</td>
        </tr>
        <tr>
            <td class="label">Tipe Kehadiran:</td>
            <td class="value">
                @if($attendance->type === 'click')
                    Klik Langsung
                @elseif($attendance->type === 'token')
                    Token ({{ $attendance->token_code }})
                @else
                    Isi Formulir
                @endif
            </td>
            <td class="label">Durasi Sesi:</td>
            <td class="value">{{ $attendance->duration_minutes }} Menit</td>
        </tr>
    </table>

    <div class="stats-box">
        <span>TOTAL PESERTA: {{ $totalUsers }} Orang</span> |
        <span style="color: #2e7d32;">HADIR: {{ $presentCount }} Orang</span> |
        <span style="color: #c62828;">ALPA: {{ $absentCount }} Orang</span> |
        <span style="color: #1565c0;">PERSENTASE: {{ $pct }}%</span>
    </div>

    <table class="data-table">
        <thead>
            <tr>
                <th width="4%" class="center">NO</th>
                <th width="15%">NIP</th>
                <th width="20%">NAMA LENGKAP</th>
                <th width="10%" class="center">STATUS</th>
                <th width="15%">WAKTU ABSEN</th>
                @if(is_array($attendance->form_schema) && count($attendance->form_schema) > 0)
                    <th>JAWABAN FORMULIR ISIAN</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @forelse($participantsData as $idx => $p)
                <tr>
                    <td class="center">{{ $idx + 1 }}</td>
                    <td>{{ $p->nip ?? '-' }}</td>
                    <td class="bold">{{ $p->name }}</td>
                    <td class="center">
                        @if($p->record)
                            <span class="badge bg-green">HADIR</span>
                        @else
                            <span class="badge bg-red">ALPA</span>
                        @endif
                    </td>
                    <td>
                        {{ $p->record && $p->record->submitted_at ? \Carbon\Carbon::parse($p->record->submitted_at)->format('d M Y, H:i') : '-' }}
                    </td>
                    @if(is_array($attendance->form_schema) && count($attendance->form_schema) > 0)
                        <td>
                            @if($p->record && is_array($p->record->form_responses))
                                <div class="response-container">
                                    @foreach($attendance->form_schema as $sIdx => $field)
                                        <div class="response-item">
                                            <div class="question">{{ $field['question'] ?? $field['label'] ?? '' }}</div>
                                            <div class="answer">{{ $p->record->form_responses[$sIdx] ?? '-' }}</div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <span style="color: #999; font-style: italic;">-</span>
                            @endif
                        </td>
                    @endif
                </tr>
            @empty
                <tr>
                    <td colspan="{{ (is_array($attendance->form_schema) && count($attendance->form_schema) > 0) ? 6 : 5 }}" class="center">
                        Tidak ada data peserta.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>

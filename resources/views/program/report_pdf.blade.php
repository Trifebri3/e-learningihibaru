@php
    $user = (object)$user;
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Raport_{{ \Str::slug($user->name) }}_{{ \Str::slug($program['program_name']) }}</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            color: #333333;
            line-height: 1.4;
            font-size: 11px;
            margin: 0;
            padding: 0;
        }
        .header-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .logo-section {
            width: 30%;
            vertical-align: middle;
        }
        .logo-placeholder {
            font-size: 20px;
            font-weight: bold;
            color: #047857;
            text-transform: uppercase;
        }
        .title-section {
            width: 70%;
            text-align: right;
            vertical-align: middle;
        }
        .title-section h1 {
            font-size: 18px;
            margin: 0;
            color: #1e293b;
            text-transform: uppercase;
            font-weight: 800;
            letter-spacing: 0.5px;
        }
        .title-section p {
            font-size: 9px;
            margin: 3px 0 0 0;
            color: #64748b;
            font-weight: bold;
        }
        .divider {
            border-top: 2px solid #e2e8f0;
            margin: 15px 0;
        }
        .biodata-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
        }
        .biodata-table td {
            padding: 8px 12px;
            vertical-align: top;
        }
        .biodata-label {
            color: #64748b;
            font-weight: bold;
            width: 15%;
        }
        .biodata-val {
            color: #1e293b;
            font-weight: bold;
            width: 35%;
        }
        .status-badge {
            display: inline-block;
            padding: 2px 6px;
            font-size: 8px;
            font-weight: bold;
            border-radius: 4px;
            text-transform: uppercase;
        }
        .badge-active {
            background-color: #dcfce7;
            color: #15803d;
        }
        .badge-deactivated {
            background-color: #fee2e2;
            color: #b91c1c;
        }
        .summary-box-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px;
        }
        .summary-box {
            width: 50%;
            padding: 12px;
            border: 1px solid #e2e8f0;
            background-color: #ffffff;
            border-radius: 8px;
            text-align: center;
        }
        .summary-box h3 {
            margin: 0 0 6px 0;
            font-size: 8px;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .summary-value {
            font-size: 20px;
            font-weight: 800;
            color: #0f172a;
        }
        .summary-desc {
            font-size: 8px;
            color: #94a3b8;
            margin: 4px 0 0 0;
        }
        .detail-title {
            font-size: 10px;
            font-weight: bold;
            color: #0f172a;
            text-transform: uppercase;
            margin-bottom: 10px;
            letter-spacing: 0.5px;
        }
        .report-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        .report-table th {
            background-color: #0f172a;
            color: #ffffff;
            font-weight: bold;
            text-transform: uppercase;
            font-size: 8px;
            padding: 8px 10px;
            text-align: left;
            border: 1px solid #0f172a;
        }
        .report-table td {
            padding: 8px 10px;
            border: 1px solid #e2e8f0;
            font-size: 9px;
        }
        .report-table tr:nth-child(even) {
            background-color: #f8fafc;
        }
        .class-title {
            font-weight: bold;
            color: #0f172a;
        }
        .class-date {
            font-size: 7.5px;
            color: #64748b;
            margin-top: 2px;
        }
        .text-center {
            text-align: center;
        }
        .class-status-badge {
            font-size: 7.5px;
            font-weight: bold;
            padding: 2px 5px;
            border-radius: 3px;
        }
        .class-pass {
            background-color: #dcfce7;
            color: #15803d;
        }
        .class-fail {
            background-color: #fef3c7;
            color: #d97706;
        }
        .footer-section {
            width: 100%;
            margin-top: 40px;
        }
        .signature-table {
            width: 100%;
            border-collapse: collapse;
        }
        .sig-col {
            width: 50%;
            vertical-align: top;
        }
        .sig-box {
            margin-left: auto;
            width: 200px;
            text-align: center;
        }
        .sig-date {
            margin-bottom: 50px;
        }
        .sig-line {
            border-bottom: 1px solid #333333;
            width: 180px;
            margin: 0 auto 5px auto;
        }
        .sig-title {
            font-size: 9px;
            color: #64748b;
        }
    </style>
</head>
<body>

    <!-- Top Header -->
    <table class="header-table">
        <tr>
            <td class="logo-section">
                <span class="logo-placeholder">IHI LMS</span>
            </td>
            <td class="title-section">
                <h1>E-Raport Hasil Belajar</h1>
                <p>Institut Hijau Indonesia • Laporan Akumulasi Pembelajaran</p>
            </td>
        </tr>
    </table>

    <div class="divider"></div>

    <!-- Biodata -->
    <table class="biodata-table">
        <tr>
            <td class="biodata-label">Nama Peserta</td>
            <td class="biodata-val">: {{ $user->name }}</td>
            <td class="biodata-label">Nama Program</td>
            <td class="biodata-val">: {{ $program['program_name'] }}</td>
        </tr>
        <tr>
            <td class="biodata-label">NIP Peserta</td>
            <td class="biodata-val">: {{ $user->nip ?? '-' }}</td>
            <td class="biodata-label">Email Peserta</td>
            <td class="biodata-val">: {{ $user->email }}</td>
        </tr>
        <tr>
            <td class="biodata-label">Status Akses</td>
            <td class="biodata-val" colspan="3">: 
                @if($programStatus && $programStatus->status === 'deactivated')
                    <span class="status-badge badge-deactivated">Dinonaktifkan</span>
                    <span style="font-size: 8px; color: #b91c1c; font-style: italic; margin-left: 5px;">(Alasan: {{ $programStatus->reason }})</span>
                @else
                    <span class="status-badge badge-active">Aktif</span>
                @endif
            </td>
        </tr>
    </table>

    <!-- Metrics Summary -->
    <table class="summary-box-table">
        <tr>
            <td style="padding-right: 10px;">
                <div class="summary-box" style="width: 100%;">
                    <h3>Rata-Rata Nilai Akhir</h3>
                    <div class="summary-value">{{ $overallGPA ?? '-' }} <span style="font-size: 10px; color: #94a3b8; font-weight: normal;">/ 100</span></div>
                    <p class="summary-desc">Rata-rata tugas & kuis lulus program</p>
                </div>
            </td>
            <td style="padding-left: 10px;">
                <div class="summary-box" style="width: 100%;">
                    <h3>Rasio Kelulusan Sesi</h3>
                    <div class="summary-value">{{ $completedClasses }} <span style="font-size: 10px; color: #94a3b8; font-weight: normal;">/ {{ count($classes) }} Kelas</span></div>
                    <p class="summary-desc">Persentase kelulusan kelas: {{ $completionRate }}%</p>
                </div>
            </td>
        </tr>
    </table>

    <!-- Detail Table -->
    <div class="detail-title">Detail Hasil Belajar per Kelas</div>
    <table class="report-table">
        <thead>
            <tr>
                <th style="width: 40%;">Nama Kelas</th>
                <th style="width: 15%;" class="text-center">Modul Wajib</th>
                <th style="width: 20%;" class="text-center">Kehadiran</th>
                <th style="width: 13%;" class="text-center">Nilai Rata-rata</th>
                <th style="width: 12%;" class="text-center">Status Kelulusan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($reportData as $row)
                @php
                    $isPass = $row['progress']['is_eligible'];
                @endphp
                <tr>
                    <td>
                        <div class="class-title">{{ $row['class']->title }}</div>
                        <div class="class-date">{{ $row['class']->execution_date->format('d M Y') }}</div>
                    </td>
                    <td class="text-center">
                        {{ $row['progress']['materials_read'] }} / {{ $row['progress']['materials_total'] }}
                    </td>
                    <td class="text-center">
                        {{ $row['progress']['attendance_present'] }} / {{ $row['progress']['attendance_total'] }} ({{ $row['progress']['attendance_percent'] }}%)
                    </td>
                    <td class="text-center" style="font-weight: bold;">
                        {{ $row['avg_score'] ?? '-' }}
                    </td>
                    <td class="text-center">
                        @if($isPass)
                            <span class="class-status-badge class-pass">LULUS</span>
                        @else
                            <span class="class-status-badge class-fail">BELUM</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center" style="color: #64748b; font-style: italic; padding: 15px;">
                        Belum ada kelas yang diselenggarakan di program ini.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Signatures -->
    <div class="footer-section">
        <table class="signature-table">
            <tr>
                <td class="sig-col">
                    <!-- Space left empty intentionally -->
                </td>
                <td class="sig-col">
                    <div class="sig-box">
                        <div class="sig-date">Jakarta, {{ now()->translatedFormat('d F Y') }}</div>
                        <div class="sig-line"></div>
                        <div class="sig-name">Admin Program IHI</div>
                        <div class="sig-title">Institut Hijau Indonesia</div>
                    </div>
                </td>
            </tr>
        </table>
    </div>

</body>
</html>

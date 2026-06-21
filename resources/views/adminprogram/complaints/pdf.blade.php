<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Data Pengaduan LMS</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 10px;
            color: #333;
            line-height: 1.4;
        }
        .header {
            text-align: center;
            margin-bottom: 15px;
            border-bottom: 2px solid #065f46; /* emerald-800 */
            padding-bottom: 8px;
        }
        .header h1 {
            margin: 0 0 4px 0;
            font-size: 16px;
            color: #065f46;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .header p {
            margin: 0;
            font-size: 10px;
            color: #666;
        }
        .meta-table {
            width: 100%;
            margin-bottom: 15px;
            border: none;
        }
        .meta-table td {
            border: none;
            padding: 2px 0;
            font-size: 9px;
        }
        .meta-table td.label {
            font-weight: bold;
            width: 12%;
            color: #555;
        }
        .meta-table td.value {
            width: 38%;
        }
        .complaints-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        .complaints-table th, .complaints-table td {
            border: 1px solid #cbd5e1; /* slate-300 */
            padding: 6px 8px;
            text-align: left;
            vertical-align: top;
        }
        .complaints-table th {
            background-color: #065f46; /* emerald-800 */
            color: white;
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .badge {
            display: inline-block;
            padding: 2px 5px;
            font-size: 8px;
            font-weight: bold;
            border-radius: 4px;
            border: 1px solid transparent;
            text-transform: uppercase;
        }
        .badge-it {
            background-color: #eff6ff;
            color: #1d4ed8;
            border-color: #dbeafe;
        }
        .badge-program {
            background-color: #faf5ff;
            color: #7e22ce;
            border-color: #f3e8ff;
        }
        .badge-pelanggaran {
            background-color: #fff1f2;
            color: #be123c;
            border-color: #ffe4e6;
        }
        .badge-lainnya {
            background-color: #f8fafc;
            color: #334155;
            border-color: #f1f5f9;
        }
        .badge-resolved {
            background-color: #ecfdf5;
            color: #047857;
            border-color: #d1fae5;
        }
        .badge-processed {
            background-color: #eff6ff;
            color: #1d4ed8;
            border-color: #dbeafe;
        }
        .badge-pending {
            background-color: #fffbeb;
            color: #b45309;
            border-color: #fef3c7;
        }
        .text-muted {
            color: #64748b;
            font-size: 8px;
        }
        .font-bold {
            font-weight: bold;
        }
        .text-rose {
            color: #be123c;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>Laporan Data Pengaduan & Aspirasi LMS</h1>
        <p>Institut Hijau Indonesia - Portal E-Learning</p>
    </div>

    <table class="meta-table">
        <tr>
            <td class="label">Dicetak Oleh:</td>
            <td class="value">{{ Auth::user()->name }} ({{ Auth::user()->email }})</td>
            <td class="label">Tanggal Cetak:</td>
            <td class="value">{{ \Carbon\Carbon::now()->format('d M Y, H:i') }} WIB</td>
        </tr>
        <tr>
            <td class="label">Total Laporan:</td>
            <td class="value">{{ $complaints->count() }} Pengaduan</td>
            <td class="label">Hak Akses:</td>
            <td class="value">{{ Auth::user()->isSuperAdmin() ? 'Super Admin' : 'Admin Program' }}</td>
        </tr>
    </table>

    <table class="complaints-table">
        <thead>
            <tr>
                <th width="4%" style="text-align: center;">No</th>
                <th width="16%">Pengirim</th>
                <th width="10%">Tipe</th>
                <th width="18%">Program / Pelaku</th>
                <th width="22%">Subjek & Detail Keluhan</th>
                <th width="9%">Tanggal</th>
                <th width="7%" style="text-align: center;">Status</th>
                <th width="14%">Tanggapan Admin</th>
            </tr>
        </thead>
        <tbody>
            @forelse($complaints as $c)
                <tr>
                    <td style="text-align: center;">{{ $loop->iteration }}</td>
                    <td>
                        <div class="font-bold">{{ $c->user_name }}</div>
                        <div class="text-muted">{{ $c->user_email }}</div>
                        @php
                            $nomorInduk = !empty($c->user_nip) ? $c->user_nip : ((isset($userNipMap) && isset($userNipMap[$c->user_id])) ? $userNipMap[$c->user_id] : ($c->nip ?? $c->user_id_number ?? null));
                        @endphp
                        @if($nomorInduk)
                            <div style="font-size: 8px; color: #0284c7; font-weight: bold; margin-top: 2px;">NIP: {{ $nomorInduk }}</div>
                        @endif
                    </td>
                    <td>
                        <span class="badge {{ $c->type === 'IT' ? 'badge-it' : ($c->type === 'PROGRAM' ? 'badge-program' : ($c->type === 'PELANGGARAN' ? 'badge-pelanggaran' : 'badge-lainnya')) }}">
                            {{ $c->type }}
                        </span>
                    </td>
                    <td>
                        @if($c->program_name)
                            <div class="font-bold text-muted">{{ $c->program_name }}</div>
                        @else
                            <div class="text-muted">-</div>
                        @endif
                        @if($c->type === 'PELANGGARAN' && $c->offender_name)
                            <div style="margin-top: 4px; font-size: 8px;">
                                Pelaku: <span class="font-bold text-rose">{{ $c->offender_name }}</span>
                            </div>
                        @endif
                    </td>
                    <td>
                        <div class="font-bold" style="margin-bottom: 4px;">{{ $c->subject }}</div>
                        <div style="font-size: 8.5px; color: #475569; white-space: pre-line;">{{ $c->content }}</div>
                        @if($c->evidence_link)
                            <div style="margin-top: 4px; font-size: 7.5px;">
                                <a href="{{ $c->evidence_link }}" target="_blank" style="color: #2563eb; text-decoration: none;">🔗 Bukti Keluhan</a>
                            </div>
                        @endif
                    </td>
                    <td>
                        <div>{{ $c->created_at->format('d M Y') }}</div>
                        <div class="text-muted">{{ $c->created_at->format('H:i') }} WIB</div>
                    </td>
                    <td style="text-align: center;">
                        <span class="badge {{ $c->status === 'resolved' ? 'badge-resolved' : ($c->status === 'processed' ? 'badge-processed' : 'badge-pending') }}">
                            {{ $c->status === 'resolved' ? 'Selesai' : ($c->status === 'processed' ? 'Diproses' : 'Pending') }}
                        </span>
                    </td>
                    <td>
                        @if($c->admin_response)
                            <div style="font-size: 8.5px; white-space: pre-line;">{{ $c->admin_response }}</div>
                            @if($c->responded_at)
                                <div class="text-muted" style="margin-top: 3px; font-size: 7.5px;">
                                    Respon: {{ $c->responded_at->format('d M Y') }}
                                </div>
                            @endif
                        @else
                            <span class="text-muted" style="font-style: italic;">Belum ditanggapi</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" style="text-align: center; color: #94a3b8; font-style: italic; padding: 20px;">
                        Tidak ada data pengaduan untuk ditampilkan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>

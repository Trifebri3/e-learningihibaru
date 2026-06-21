<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Kelas Akan Dimulai 15 Menit Lagi!</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; color: #333333; line-height: 1.6; background-color: #f8fafc; margin: 0; padding: 20px; }
        .container { max-width: 600px; background: #ffffff; padding: 30px; border-radius: 16px; box-shadow: 0 4px 12px rgba(15, 23, 42, 0.03); margin: 0 auto; border: 1px solid #e2e8f0; }
        .header { border-bottom: 2px solid #f1f5f9; padding-bottom: 18px; margin-bottom: 25px; }
        .title { color: #065f46; font-size: 20px; font-weight: 800; margin: 0 0 8px 0; letter-spacing: -0.025em; }
        .meta { font-size: 13px; color: #475569; line-height: 1.8; }
        .meta strong { color: #0f172a; }
        .status-badge { display: inline-block; padding: 2px 8px; font-size: 11px; font-weight: 700; background-color: #059669; color: #ffffff; border-radius: 6px; text-transform: uppercase; letter-spacing: 0.05em; }
        .section-title { margin: 0 0 8px 0; font-size: 13px; font-weight: 700; color: #475569; text-transform: uppercase; letter-spacing: 0.05em; }
        .content-box { background-color: #f0fdf4; border-left: 4px solid #059669; padding: 20px; border-radius: 0 12px 12px 0; margin-bottom: 25px; font-size: 14px; color: #1e3a1e; }
        .detail-row { margin-bottom: 10px; }
        .btn-action { display: inline-block; background-color: #10b981; color: #ffffff !important; text-decoration: none; padding: 12px 24px; font-size: 14px; font-weight: 700; border-radius: 10px; text-align: center; margin-top: 15px; box-shadow: 0 4px 6px rgba(16, 185, 129, 0.2); }
        .btn-action:hover { background-color: #059669; }
        .footer-text { font-size: 13px; color: #475569; margin-top: 25px; border-top: 1px solid #f1f5f9; padding-top: 20px; }
        .footer { margin-top: 25px; font-size: 11px; color: #94a3b8; text-align: center; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1 class="title">🔔 Pengingat Sesi Kelas</h1>
            <div class="meta">
                Halo <strong>{{ $participant['name'] }}</strong>,<br>
                Sesi kelas berikut akan segera dimulai dalam waktu <strong>15 menit</strong>. Silakan bersiap untuk masuk ke ruang kelas digital.
            </div>
        </div>

        <div style="margin-bottom: 22px;">
            <p class="section-title">Detail Kelas:</p>
            <div class="content-box">
                <div class="detail-row">Nama Kelas: <strong>{{ $courseClass->title }}</strong></div>
                <div class="detail-row">Waktu Mulai: <strong>{{ substr($courseClass->start_time, 0, 5) }} WIB</strong></div>
                <div class="detail-row">Tanggal: <strong>{{ $courseClass->execution_date->format('d M Y') }}</strong></div>
                <div class="detail-row">Tipe Lokasi: <span class="status-badge">{{ $courseClass->location_type }}</span></div>
                @if($courseClass->location_type === 'Online' && $courseClass->zoom_link)
                    <div class="detail-row" style="margin-top: 12px;">
                        Link Pertemuan (Zoom): <a href="{{ $courseClass->zoom_link }}" style="color: #059669; font-weight: 700; text-decoration: underline;">Klik di sini untuk bergabung</a>
                    </div>
                @elseif($courseClass->location_details)
                    <div class="detail-row">Detail Lokasi: <strong>{{ $courseClass->location_details }}</strong></div>
                @endif
                
                <div style="text-align: center; margin-top: 10px;">
                    <a href="{{ route('participant.classes.show', $courseClass->id) }}" class="btn-action">MASUK KELAS SEKARANG</a>
                </div>
            </div>
        </div>

        <p class="footer-text">
            Pastikan koneksi internet Anda stabil sebelum kelas dimulai. Kehadiran Anda dalam sesi ini sangat menentukan kelulusan program.
        </p>

        <div class="footer">
            Email otomatis dari Green eLearning LMS - Institut Hijau Indonesia.
        </div>
    </div>
</body>
</html>

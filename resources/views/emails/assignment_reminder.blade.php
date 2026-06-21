<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Pengingat Batas Pengumpulan Tugas (H-1)</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; color: #333333; line-height: 1.6; background-color: #f8fafc; margin: 0; padding: 20px; }
        .container { max-width: 600px; background: #ffffff; padding: 30px; border-radius: 16px; box-shadow: 0 4px 12px rgba(15, 23, 42, 0.03); margin: 0 auto; border: 1px solid #e2e8f0; }
        .header { border-bottom: 2px solid #f1f5f9; padding-bottom: 18px; margin-bottom: 25px; }
        .title { color: #b45309; font-size: 20px; font-weight: 800; margin: 0 0 8px 0; letter-spacing: -0.025em; }
        .meta { font-size: 13px; color: #475569; line-height: 1.8; }
        .meta strong { color: #0f172a; }
        .status-badge { display: inline-block; padding: 2px 8px; font-size: 11px; font-weight: 700; background-color: #b45309; color: #ffffff; border-radius: 6px; text-transform: uppercase; letter-spacing: 0.05em; }
        .section-title { margin: 0 0 8px 0; font-size: 13px; font-weight: 700; color: #475569; text-transform: uppercase; letter-spacing: 0.05em; }
        .content-box { background-color: #fef3c7; border-left: 4px solid #d97706; padding: 20px; border-radius: 0 12px 12px 0; margin-bottom: 25px; font-size: 14px; color: #451a03; }
        .detail-row { margin-bottom: 10px; }
        .btn-action { display: inline-block; background-color: #d97706; color: #ffffff !important; text-decoration: none; padding: 12px 24px; font-size: 14px; font-weight: 700; border-radius: 10px; text-align: center; margin-top: 15px; box-shadow: 0 4px 6px rgba(217, 119, 6, 0.2); }
        .btn-action:hover { background-color: #b45309; }
        .footer-text { font-size: 13px; color: #475569; margin-top: 25px; border-top: 1px solid #f1f5f9; padding-top: 20px; }
        .footer { margin-top: 25px; font-size: 11px; color: #94a3b8; text-align: center; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1 class="title">⏰ Batas Pengumpulan Tugas Tersisa 24 Jam</h1>
            <div class="meta">
                Halo <strong>{{ $participant['name'] }}</strong>,<br>
                Tugas berikut akan segera ditutup dalam waktu <strong>1 hari (H-1)</strong>. Kami mendeteksi bahwa Anda belum mengumpulkan tugas ini atau tugas Anda membutuhkan revisi.
            </div>
        </div>

        <div style="margin-bottom: 22px;">
            <p class="section-title">Detail Tugas:</p>
            <div class="content-box">
                <div class="detail-row">Judul Tugas: <strong>{{ $assignment->title }}</strong></div>
                <div class="detail-row">Kelas: <strong>{{ $assignment->courseClass->title ?? '-' }}</strong></div>
                <div class="detail-row">Tenggat Waktu: <strong style="color: #b45309;">{{ $assignment->due_date->format('d M Y, H:i') }} WIB</strong></div>
                <div class="detail-row">Status Pengerjaan: <span class="status-badge">Belum Lengkap</span></div>
                
                <div style="text-align: center; margin-top: 10px;">
                    <a href="{{ route('participant.assignments.show', $assignment->id) }}" class="btn-action">KERJAKAN & KUMPULKAN TUGAS</a>
                </div>
            </div>
        </div>

        <p class="footer-text">
            Harap segera menyelesaikan pengumpulan tugas sebelum waktu tenggat habis. Keterlambatan pengumpulan tugas dapat mempengaruhi nilai kelayakan akhir Anda.
        </p>

        <div class="footer">
            Email otomatis dari Green eLearning LMS - Institut Hijau Indonesia.
        </div>
    </div>
</body>
</html>

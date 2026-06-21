<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Pengaduan Anda Telah Ditanggapi</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; color: #333333; line-height: 1.6; background-color: #f8fafc; margin: 0; padding: 20px; }
        .container { max-width: 600px; background: #ffffff; padding: 30px; border-radius: 16px; box-shadow: 0 4px 12px rgba(15, 23, 42, 0.03); margin: 0 auto; border: 1px solid #e2e8f0; }
        .header { border-bottom: 2px solid #f1f5f9; padding-bottom: 18px; margin-bottom: 25px; }
        .title { color: #0f172a; font-size: 22px; font-weight: 800; margin: 0 0 8px 0; tracking-tight: -0.025em; }
        .meta { font-size: 13px; color: #475569; line-height: 1.8; }
        .meta strong { color: #0f172a; }
        .status-badge { display: inline-block; padding: 2px 8px; font-size: 11px; font-weight: 700; background-color: #065f46; color: #ffffff; border-radius: 4px; uppercase; text-transform: uppercase; letter-spacing: 0.05em; }
        .section-title { margin: 0 0 6px 0; font-size: 13px; font-weight: 700; color: #475569; text-transform: uppercase; letter-spacing: 0.05em; }
        .content-box { background-color: #f8fafc; border-left: 4px solid #94a3b8; padding: 15px; border-radius: 0 8px 8px 0; margin-bottom: 20px; font-size: 14px; color: #334155; }
        .response-box { background-color: #f0fdf4; border-left: 4px solid #059669; padding: 15px; border-radius: 0 8px 8px 0; margin-bottom: 20px; font-size: 14px; color: #065f46; font-weight: 500; }
        .timestamp { font-size: 11px; color: #64748b; margin: 6px 0 0 0; }
        .footer-text { font-size: 13px; color: #334155; margin-top: 25px; border-bottom: 1px solid #f1f5f9; padding-bottom: 20px; }
        .footer { margin-top: 25px; font-size: 11px; color: #94a3b8; text-align: center; padding-top: 5px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1 class="title">Pengaduan Anda Telah Ditanggapi</h1>
            <div class="meta">
                Subjek: <strong>{{ $complaint->subject }}</strong><br>
                Tanggal Pengaduan: {{ $complaint->created_at->format('d M Y, H:i') }}<br>
                Status Pengerjaan: <span class="status-badge">Selesai</span>
            </div>
        </div>

        <div style="margin-bottom: 22px;">
            <p class="section-title">Isi Pengaduan Anda:</p>
            <div class="content-box">
                {!! nl2br(e($complaint->content)) !!}
            </div>
        </div>

        <div style="margin-bottom: 22px;">
            <p class="section-title" style="color: #059669;">Tanggapan Resmi Administrator:</p>
            <div class="response-box">
                {!! nl2br(e($complaint->admin_response)) !!}
            </div>
            <p class="timestamp">
                Ditanggapi oleh: <strong>{{ $complaint->responder->name ?? 'Administrator' }}</strong> pada {{ $complaint->responded_at->format('d M Y, H:i') }}
            </p>
        </div>

        <p class="footer-text">
            Terima kasih telah berkontribusi untuk meningkatkan kenyamanan sistem pelayanan kami. Jika Anda masih memiliki kendala lanjutan mengenai hal ini, Anda dipersilakan untuk mengajukan laporan pengaduan baru melalui sistem aplikasi internal.
        </p>

        <div class="footer">
            Email otomatis dari Green eLearning LMS - Institut Hijau Indonesia.
        </div>
    </div>
</body>
</html>

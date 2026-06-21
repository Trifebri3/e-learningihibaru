<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Pengaduan Baru Diterima</title>
    <style>
        body { font-family: 'Segoe UI', Arial, sans-serif; color: #333333; line-height: 1.6; background-color: #f8fafc; margin: 0; padding: 20px; }
        .container { max-width: 600px; background: #ffffff; padding: 30px; border-radius: 16px; box-shadow: 0 4px 12px rgba(15, 23, 42, 0.03); margin: 0 auto; border: 1px solid #e2e8f0; }
        .header { border-bottom: 2px solid #f1f5f9; padding-bottom: 18px; margin-bottom: 25px; }
        .title { color: #0f172a; font-size: 22px; font-weight: 800; margin: 0 0 8px 0; tracking-tight: -0.025em; }
        .meta { font-size: 13px; color: #475569; line-height: 1.8; }
        .meta strong { color: #0f172a; }

        /* Skema Warna Badge Emerald Formal */
        .badge { display: inline-block; padding: 2px 8px; font-size: 11px; font-weight: 700; border-radius: 4px; text-transform: uppercase; letter-spacing: 0.05em; }
        .badge-it { background-color: #065f46; color: #ffffff; }
        .badge-program { background-color: #047857; color: #ffffff; }
        .badge-lainnya { background-color: #64748b; color: #ffffff; }

        .section-title { margin: 0 0 6px 0; font-size: 13px; font-weight: 700; color: #475569; text-transform: uppercase; letter-spacing: 0.05em; }
        .subject-title { color: #0f172a; font-size: 16px; font-weight: 700; margin: 0 0 15px 0; }
        .content-box { background-color: #f8fafc; border-left: 4px solid #059669; padding: 15px; border-radius: 0 8px 8px 0; margin-bottom: 20px; font-size: 14px; color: #334155; }

        /* Tautan Bukti Premium */
        .evidence-box { background-color: #f0fdf4; border-left: 4px solid #10b981; padding: 12px; border-radius: 0 8px 8px 0; font-size: 13px; }
        .evidence-link { color: #047857; font-weight: 600; text-decoration: none; border-bottom: 1px dashed #047857; }
        .evidence-link:hover { color: #065f46; border-bottom-style: solid; }

        .footer-text { font-size: 13px; color: #334155; margin-top: 25px; border-bottom: 1px solid #f1f5f9; padding-bottom: 20px; }
        .footer { margin-top: 25px; font-size: 11px; color: #94a3b8; text-align: center; padding-top: 5px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1 class="title">Pengaduan Baru Terdaftar</h1>
            <div class="meta">
                Dari: <strong>{{ $complaint->user_name }}</strong> ({{ $complaint->user_email }})<br>
                Tanggal Laporan: {{ $complaint->created_at->format('d M Y, H:i') }}<br>
                Tipe Pengaduan:
                <span class="badge badge-{{ strtolower($complaint->type) }}">
                    {{ $complaint->type }}
                </span>
                @if($complaint->type === 'PROGRAM')
                    - Program: <strong>{{ $complaint->program_name }}</strong>
                @endif
            </div>
        </div>

        <div style="margin-bottom: 22px;">
            <div class="subject-title">Subjek: {{ $complaint->subject }}</div>

            <p class="section-title">Isi Pengaduan Lapangan:</p>
            <div class="content-box">
                {!! nl2br(e($complaint->content)) !!}
            </div>

            @if($complaint->evidence_link)
                <p class="section-title">Tautan Berkas Bukti:</p>
                <div class="evidence-box">
                    <a href="{{ $complaint->evidence_link }}" target="_blank" class="evidence-link">
                        {{ $complaint->evidence_link }}
                    </a>
                </div>
            @endif
        </div>

        <p class="footer-text">
            Sistem mendeteksi adanya laporan masuk baru. Mohon segera tinjau berkas pengaduan ini melalui panel Administrator LMS untuk memberikan tindak lanjut dan tanggapan yang diperlukan.
        </p>

        <div class="footer">
            Email otomatis dari Green eLearning LMS - Institut Hijau Indonesia.
        </div>
    </div>
</body>
</html>

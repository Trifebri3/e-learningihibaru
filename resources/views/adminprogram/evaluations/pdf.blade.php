<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Evaluasi - {{ $evaluation->title }}</title>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            font-size: 11px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #2e7d32;
            padding-bottom: 10px;
        }
        .header h1 {
            margin: 0 0 5px 0;
            font-size: 18px;
            color: #2e7d32;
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
            background-color: #e8f5e9;
            border: 1px solid #c8e6c9;
            border-radius: 6px;
            padding: 10px;
            margin-bottom: 25px;
            text-align: center;
        }
        .stats-box span {
            font-size: 12px;
            font-weight: bold;
            color: #2e7d32;
        }
        .question-card {
            background-color: #fff;
            border: 1px solid #e0e0e0;
            border-radius: 6px;
            padding: 12px;
            margin-bottom: 15px;
            page-break-inside: avoid;
        }
        .question-title {
            font-size: 12px;
            font-weight: bold;
            color: #1b5e20;
            margin-bottom: 8px;
            border-bottom: 1px solid #f0f0f0;
            padding-bottom: 5px;
        }
        .question-type {
            font-size: 9px;
            color: #888;
            font-weight: normal;
            float: right;
            text-transform: uppercase;
        }
        .scale-avg {
            font-size: 24px;
            font-weight: bold;
            color: #2e7d32;
            text-align: center;
            margin-bottom: 10px;
        }
        .scale-table {
            width: 100%;
            border-collapse: collapse;
        }
        .scale-table td {
            padding: 3px 5px;
            font-size: 10px;
            border-bottom: 1px solid #f5f5f5;
        }
        .bar-bg {
            background-color: #f0f0f0;
            height: 8px;
            border-radius: 4px;
            width: 100%;
            display: inline-block;
            vertical-align: middle;
        }
        .bar-fill {
            background-color: #4caf50;
            height: 8px;
            border-radius: 4px;
        }
        .text-answer {
            background-color: #fafafa;
            border-left: 3px solid #4caf50;
            padding: 6px;
            margin-bottom: 5px;
            font-style: italic;
            font-size: 10px;
        }
        .respondent-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        .respondent-table th, .respondent-table td {
            border: 1px solid #e0e0e0;
            padding: 6px 8px;
            font-size: 10px;
            text-align: left;
        }
        .respondent-table th {
            background-color: #2e7d32;
            color: white;
        }
        .page-break {
            page-break-before: always;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>LAPORAN HASIL RESPONS EVALUASI</h1>
        <p>Target Evaluasi: <strong>{{ $evaluation->getTargetName() }}</strong></p>
    </div>

    <table class="info-table">
        <tr>
            <td class="label">Judul Evaluasi:</td>
            <td class="value" style="font-weight: bold;">{{ $evaluation->title }}</td>
            <td class="label">Tanggal Cetak:</td>
            <td class="value">{{ \Carbon\Carbon::now()->format('d M Y, H:i') }} WIB</td>
        </tr>
        <tr>
            <td class="label">Deskripsi:</td>
            <td class="value" colspan="3">{{ $evaluation->description ?? 'Tidak ada deskripsi.' }}</td>
        </tr>
    </table>

    <div class="stats-box">
        <span>TOTAL RESPONDEN: {{ $totalResponses }} ORANG</span>
    </div>

    <h2>A. Ringkasan Jawaban Per Pertanyaan</h2>

    @foreach($evaluation->questions as $question)
        @php
            $analytic = $analytics[$question->id] ?? null;
        @endphp
        @if($analytic)
            <div class="question-card">
                <div class="question-title">
                    <span class="question-type">
                        @if($question->question_type === 'scale') Skala Rating
                        @elseif($question->question_type === 'text') Jawaban Bebas
                        @elseif($question->question_type === 'single_choice') Pilihan Ganda
                        @elseif($question->question_type === 'multiple_choice') Kotak Centang
                        @endif
                    </span>
                    Pertanyaan {{ $loop->iteration }}: {{ $question->question_text }}
                </div>

                @if($question->question_type === 'scale')
                    <div style="float: left; width: 30%; text-align: center; border-right: 1px solid #eee; padding-right: 10px;">
                        <span style="font-size: 10px; color: #777; uppercase font-weight: bold;">Rata-rata Rating</span>
                        <div class="scale-avg">{{ $analytic['average'] }}</div>
                        <span style="font-size: 9px; color: #888;">Skala {{ $question->options['min'] ?? 1 }} - {{ $question->options['max'] ?? 5 }}</span>
                    </div>
                    <div style="float: right; width: 65%;">
                        <table class="scale-table">
                            @foreach($analytic['distribution'] as $val => $count)
                                @php
                                    $pct = $totalResponses > 0 ? round(($count / $totalResponses) * 100) : 0;
                                @endphp
                                <tr>
                                    <td width="10%"><strong>{{ $val }}</strong></td>
                                    <td width="70%">
                                        <div class="bar-bg">
                                            <div class="bar-fill" style="width: {{ $pct }}%"></div>
                                        </div>
                                    </td>
                                    <td width="20%" style="text-align: right; color: #555;">{{ $count }} ({{ $pct }}%)</td>
                                </tr>
                            @endforeach
                        </table>
                    </div>
                    <div style="clear: both;"></div>

                @elseif($question->question_type === 'text')
                    <div class="text-answers-list">
                        @forelse($analytic['answers'] as $ans)
                            <div class="text-answer">"{!! nl2br(e($ans)) !!}"</div>
                        @empty
                            <p style="color: #999; font-style: italic; font-size: 10px;">Belum ada tanggapan.</p>
                        @endforelse
                    </div>

                @elseif($question->question_type === 'single_choice' || $question->question_type === 'multiple_choice')
                    <table class="scale-table">
                        @foreach($analytic['frequency'] as $opt => $count)
                            @php
                                $totalSelections = array_sum($analytic['frequency']);
                                $pct = $totalResponses > 0 ? round(($count / $totalResponses) * 100) : 0;
                            @endphp
                            <tr>
                                <td width="30%"><strong>{{ $opt }}</strong></td>
                                <td width="55%">
                                    <div class="bar-bg">
                                        <div class="bar-fill" style="width: {{ $pct }}%"></div>
                                    </div>
                                </td>
                                <td width="15%" style="text-align: right; color: #555;">{{ $count }} ({{ $pct }}%)</td>
                            </tr>
                        @endforeach
                    </table>
                @endif
            </div>
        @endif
    @endforeach

    <div class="page-break"></div>

    <h2>B. Daftar Responden</h2>
    <table class="respondent-table">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="35%">Nama Responden</th>
                <th width="30%">NIP</th>
                <th width="30%">Waktu Submit</th>
            </tr>
        </thead>
        <tbody>
            @forelse($evaluation->responses as $response)
                @php
                    $participant = $participantsMap[$response->user_id] ?? null;
                    $name = $participant->name ?? 'Peserta #' . $response->user_id;
                    $nip = $participant->nip ?? $participant->nomor_induk ?? $participant->nomor_induk_pegawai ?? $participant->username ?? '-';
                @endphp
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td style="font-weight: bold;">{{ $name }}</td>
                    <td>{{ $nip }}</td>
                    <td>{{ $response->created_at->format('d M Y, H:i') }} WIB</td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" style="text-align: center; color: #999; font-style: italic;">Belum ada tanggapan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>

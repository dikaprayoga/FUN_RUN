<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>E-Tiket Fun Run - {{ $ticket->bib_number ?? $ticket->ticket_code }}</title>
    <style>
        @page {
            margin: 15mm;
        }
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            color: #1e293b;
            margin: 0;
            padding: 0;
            font-size: 13px;
            line-height: 1.5;
        }
        .container {
            border: 2px dashed #0284c7;
            border-radius: 12px;
            padding: 24px;
            background-color: #ffffff;
        }
        .header {
            text-align: center;
            border-bottom: 2px solid #e2e8f0;
            padding-bottom: 16px;
            margin-bottom: 20px;
        }
        .event-title {
            font-size: 24px;
            font-weight: 800;
            color: #0369a1;
            margin: 0 0 4px 0;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .event-subtitle {
            font-size: 13px;
            color: #64748b;
            margin: 0;
        }
        .bib-card {
            background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%);
            background-color: #0284c7;
            color: #ffffff;
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            margin-bottom: 24px;
        }
        .category-pill {
            display: inline-block;
            background-color: #f59e0b;
            color: #ffffff;
            font-size: 14px;
            font-weight: bold;
            padding: 4px 16px;
            border-radius: 20px;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 8px;
        }
        .bib-title {
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 2px;
            opacity: 0.9;
            margin-bottom: 4px;
        }
        .bib-number {
            font-size: 48px;
            font-weight: 900;
            letter-spacing: 3px;
            margin: 0;
            font-family: 'Courier New', Courier, monospace;
        }
        .runner-name-banner {
            font-size: 18px;
            font-weight: 600;
            margin-top: 6px;
            text-transform: uppercase;
        }
        .content-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .content-table td {
            vertical-align: top;
        }
        .qr-section {
            width: 180px;
            text-align: center;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 12px;
            background-color: #f8fafc;
        }
        .qr-section img {
            width: 140px;
            height: 140px;
        }
        .qr-code-text {
            font-family: monospace;
            font-size: 11px;
            color: #475569;
            margin-top: 6px;
            word-break: break-all;
        }
        .info-table {
            width: 100%;
            border-collapse: collapse;
        }
        .info-table th {
            text-align: left;
            padding: 6px 10px;
            font-size: 11px;
            color: #64748b;
            text-transform: uppercase;
            width: 35%;
            border-bottom: 1px solid #f1f5f9;
        }
        .info-table td {
            padding: 6px 10px;
            font-size: 12px;
            font-weight: 600;
            color: #0f172a;
            border-bottom: 1px solid #f1f5f9;
        }
        .section-heading {
            font-size: 13px;
            font-weight: bold;
            color: #0369a1;
            text-transform: uppercase;
            margin: 16px 0 8px 0;
            border-left: 3px solid #0284c7;
            padding-left: 8px;
        }
        .rpc-box {
            background-color: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 8px;
            padding: 12px;
            margin-bottom: 16px;
        }
        .rpc-box h4 {
            margin: 0 0 6px 0;
            color: #166534;
            font-size: 12px;
            text-transform: uppercase;
        }
        .rpc-box p {
            margin: 0;
            font-size: 11px;
            color: #15803d;
        }
        .terms {
            font-size: 10px;
            color: #64748b;
            border-top: 1px solid #e2e8f0;
            padding-top: 12px;
            margin-top: 16px;
        }
        .terms ol {
            margin: 4px 0 0 16px;
            padding: 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1 class="event-title">{{ $ticket->category->event->title ?? 'SMAKZIE FUN RUN 2026' }}</h1>
            <p class="event-subtitle">
                {{ \Carbon\Carbon::parse($ticket->category->event->event_date)->isoFormat('dddd, D MMMM Y') }} &bull; 
                Start: {{ $ticket->category->event->start_time ?? '06:00 WIB' }} &bull; 
                {{ $ticket->category->event->location }}
            </p>
        </div>

        <!-- Athletic BIB Card -->
        <div class="bib-card">
            <div class="category-pill">{{ $ticket->category->name }} ({{ $ticket->category->distance_km }} KM)</div>
            <div class="bib-title">NOMOR DADA (BIB NUMBER)</div>
            <div class="bib-number">{{ $ticket->bib_number ?? 'PENDING' }}</div>
            <div class="runner-name-banner">{{ $ticket->runner_name }}</div>
        </div>

        <!-- Details & QR Code -->
        <table class="content-table">
            <tr>
                <td style="padding-right: 18px;">
                    <div class="section-heading">Data Peserta & Medis</div>
                    <table class="info-table">
                        <tr>
                            <th>No. Tiket</th>
                            <td>{{ $ticket->ticket_code }}</td>
                        </tr>
                        <tr>
                            <th>NIK / No KTP</th>
                            <td>{{ $ticket->runner_id_card }}</td>
                        </tr>
                        <tr>
                            <th>Email & No HP</th>
                            <td>{{ $ticket->runner_email }} | {{ $ticket->runner_phone }}</td>
                        </tr>
                        <tr>
                            <th>Ukuran Jersey</th>
                            <td><strong style="color: #0284c7; font-size: 13px;">{{ $ticket->jersey_size }}</strong></td>
                        </tr>
                        <tr>
                            <th>Golongan Darah</th>
                            <td>{{ $ticket->blood_type }}</td>
                        </tr>
                        <tr>
                            <th>Kontak Darurat</th>
                            <td>{{ $ticket->emergency_contact_name }} ({{ $ticket->emergency_contact_phone }})</td>
                        </tr>
                    </table>
                </td>
                <td class="qr-section">
                    <div style="font-size: 11px; font-weight: bold; color: #0284c7; margin-bottom: 8px;">SCAN UNTUK VERIFIKASI</div>
                    <img src="{{ $qrCodeDataUri }}" alt="QR Code Tiket">
                    <div class="qr-code-text">{{ $ticket->qr_code_hash }}</div>
                    <div style="margin-top: 8px; font-size: 10px; color: #64748b;">
                        Status Race Pack: 
                        <strong style="color: {{ $ticket->is_race_pack_collected ? '#16a34a' : '#ea580c' }}">
                            {{ $ticket->is_race_pack_collected ? 'SUDAH DIAMBIL' : 'BELUM DIAMBIL' }}
                        </strong>
                    </div>
                </td>
            </tr>
        </table>

        <!-- Race Pack Collection Box -->
        <div class="rpc-box">
            <h4>Jadwal & Lokasi Pengambilan Race Pack (RPC)</h4>
            <p>
                <strong>Lokasi:</strong> {{ $ticket->category->event->rpc_location ?? 'Kampus SMKN 1 Cianjur' }}<br>
                <strong>Jadwal:</strong> {{ \Carbon\Carbon::parse($ticket->category->event->rpc_start_date)->isoFormat('D MMM') }} - {{ \Carbon\Carbon::parse($ticket->category->event->rpc_end_date)->isoFormat('D MMM Y') }} (10:00 - 20:00 WIB)<br>
                <strong>Syarat:</strong> Tunjukkan e-tiket ini (fisik/digital di HP) dan KTP asli pemegang tiket saat verifikasi panitia.
            </p>
        </div>

        <!-- Terms -->
        <div class="terms">
            <strong>Ketentuan Peserta:</strong>
            <ol>
                <li>E-Tiket ini adalah bukti sah kepesertaan Fun Run dan tidak dapat dipindahtangankan tanpa persetujuan resmi panitia.</li>
                <li>Nomor BIB harus selalu terpasang di bagian depan baju lari selama ajang lari berlangsung.</li>
                <li>Peserta diharapkan hadir minimal 45 menit sebelum flag-off (pemberangkatan).</li>
            </ol>
        </div>
    </div>
</body>
</html>

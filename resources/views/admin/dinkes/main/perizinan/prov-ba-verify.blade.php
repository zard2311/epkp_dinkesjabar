<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Outfit', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 20px;
            box-sizing: border-box;
        }
        .card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            padding: 40px;
            max-width: 550px;
            width: 100%;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            border: 1px solid rgba(255, 255, 255, 0.5);
            text-align: center;
        }
        .icon-badge {
            width: 80px;
            height: 80px;
            background: #2dce89;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 36px;
            margin: 0 auto 25px;
            box-shadow: 0 10px 20px rgba(45, 206, 137, 0.3);
            animation: pulse 2s infinite;
        }
        h1 {
            color: #2b354f;
            font-size: 24px;
            margin-bottom: 10px;
            font-weight: 700;
        }
        .status-badge {
            display: inline-block;
            background: rgba(45, 206, 137, 0.15);
            color: #2dce89;
            padding: 6px 16px;
            border-radius: 50px;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 25px;
        }
        .message-box {
            background: #ffffff;
            border-left: 5px solid #2dce89;
            padding: 20px;
            border-radius: 12px;
            text-align: left;
            margin-bottom: 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.02);
        }
        .message-box p {
            margin: 0;
            color: #4a5568;
            font-size: 16px;
            line-height: 1.6;
        }
        .details-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
            margin-bottom: 25px;
        }
        .details-table th, .details-table td {
            padding: 12px;
            border-bottom: 1px solid #edf2f7;
            font-size: 14px;
        }
        .details-table th {
            color: #718096;
            font-weight: 500;
            width: 40%;
        }
        .details-table td {
            color: #2d3748;
            font-weight: 600;
        }
        .footer-note {
            color: #a0aec0;
            font-size: 12px;
            margin-top: 20px;
        }
        @keyframes pulse {
            0% {
                transform: scale(1);
                box-shadow: 0 0 0 0 rgba(45, 206, 137, 0.4);
            }
            70% {
                transform: scale(1.05);
                box-shadow: 0 0 0 15px rgba(45, 206, 137, 0);
            }
            100% {
                transform: scale(1);
                box-shadow: 0 0 0 0 rgba(45, 206, 137, 0);
            }
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="icon-badge">
            <i class="fas fa-check-circle"></i>
        </div>
        <h1>Tanda Tangan Terverifikasi</h1>
        <div class="status-badge">
            <i class="fas fa-shield-alt mr-1"></i> DOKUMEN SAH & ASLI
        </div>

        <div class="message-box">
            <p>
                Dokumen Berita Acara ini <strong>SAH</strong> dan disetujui oleh:
                <br>
                1. <strong>{{ $foundSignature['name'] }}</strong> (Perwakilan <strong>{{ $foundSignature['instansi'] }}</strong>)
                @if(!empty($foundSignature['name_2']))
                    <br>
                    2. <strong>{{ $foundSignature['name_2'] }}</strong> (Perwakilan <strong>{{ $foundSignature['instansi_2'] }}</strong>)
                @endif
                <br>
                Pada tanggal <strong>{{ \Carbon\Carbon::parse($foundSignature['approved_at'])->translatedFormat('d F Y, H:i') }} WIB</strong>.
            </p>
        </div>

        <table class="details-table">
            <tr>
                <th>Puskesmas</th>
                <td>{{ $foundIdentity->nama_puskesmas }}</td>
            </tr>
            <tr>
                <th>Kabupaten/Kota</th>
                <td>{{ $foundIdentity->kabupaten_kota ?? '—' }}</td>
            </tr>
            <tr>
                <th>Tahun Usulan</th>
                <td>{{ $foundIdentity->year }}</td>
            </tr>
            <tr>
                <th>Instansi Penyetuju</th>
                <td>{{ $partyLabel }}</td>
            </tr>
            <tr>
                <th>Penyetuju 1</th>
                <td>{{ $foundSignature['name'] }} ({{ $foundSignature['instansi'] }})</td>
            </tr>
            <tr>
                <th>No HP Penyetuju 1</th>
                <td>{{ strlen($foundSignature['phone'] ?? '') > 4 ? substr($foundSignature['phone'], 0, -4) . '****' : ($foundSignature['phone'] ?? '—') }}</td>
            </tr>
            @if(!empty($foundSignature['name_2']))
                <tr>
                    <th>Penyetuju 2</th>
                    <td>{{ $foundSignature['name_2'] }} ({{ $foundSignature['instansi_2'] ?? '—' }})</td>
                </tr>
                <tr>
                    <th>No HP Penyetuju 2</th>
                    <td>{{ strlen($foundSignature['phone_2'] ?? '') > 4 ? substr($foundSignature['phone_2'], 0, -4) . '****' : ($foundSignature['phone_2'] ?? '—') }}</td>
                </tr>
            @endif
        </table>

        <div class="footer-note">
            <i class="fas fa-lock mr-1"></i> Sistem Informasi Perizinan Terpadu Puskesmas (DINKES)<br>
            Verifikasi digital ini diterbitkan secara otomatis dan dijamin keasliannya oleh sistem.
        </div>
    </div>
</body>
</html>

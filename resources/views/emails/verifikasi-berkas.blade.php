<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Verifikasi Berkas</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            line-height: 1.5;
            color: #374151;
            background-color: #f8fafc;
        }
        
        .email-container {
            max-width: 480px;
            margin: 16px auto;
            background: #ffffff;
            border-radius: 6px;
            box-shadow: 0 2px 10px rgba(59, 130, 246, 0.08);
            border: 1px solid #e5e7eb;
            overflow: hidden;
        }
        
        .email-header {
            @if($status === 'diterima')
                background-color: #059669;
            @else
                background-color: #dc2626;
            @endif
            color: white;
            text-align: center;
            padding: 20px 16px;
        }
        
        .email-header h1 {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 4px;
        }
        
        .email-header p {
            font-size: 13px;
            font-weight: 400;
            opacity: 0.9;
        }
        
        .email-body {
            padding: 24px 20px;
        }
        
        .greeting {
            font-size: 15px;
            font-weight: 500;
            margin-bottom: 16px;
            @if($status === 'diterima')
                color: #059669;
            @else
                color: #dc2626;
            @endif
        }
        
        .message {
            font-size: 14px;
            margin-bottom: 16px;
            color: #64748b;
            line-height: 1.5;
        }
        
        .status-box {
            @if($status === 'diterima')
                background-color: #f0fdf4;
                border-left: 4px solid #059669;
            @else
                background-color: #fef2f2;
                border-left: 4px solid #dc2626;
            @endif
            padding: 16px;
            margin: 16px 0;
            border-radius: 4px;
        }
        
        .status-box h3 {
            @if($status === 'diterima')
                color: #059669;
            @else
                color: #dc2626;
            @endif
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 8px;
        }
        
        .jadwal-tes {
            background-color: #eff6ff;
            border-left: 4px solid #3b82f6;
            padding: 16px;
            margin: 16px 0;
            border-radius: 4px;
        }
        
        .jadwal-tes h4 {
            color: #1e40af;
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 8px;
        }
        
        .tanggal-tes {
            font-size: 18px;
            font-weight: 600;
            color: #1e40af;
            background-color: white;
            padding: 10px 16px;
            border-radius: 6px;
            text-align: center;
            margin: 8px 0;
            border: 2px solid #3b82f6;
        }
        
        .next-steps {
            background-color: #eff6ff;
            border-left: 4px solid #3b82f6;
            padding: 12px;
            margin: 16px 0;
            border-radius: 4px;
        }
        
        .next-steps h4 {
            color: #1e40af;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
        }
        
        .next-steps ul {
            margin: 8px 0 0 16px;
            padding: 0;
        }
        
        .next-steps li {
            font-size: 12px;
            color: #64748b;
            margin-bottom: 4px;
        }

        .catatan-admin {
            background-color: #f8fafc;
            border: 1px solid #e5e7eb;
            padding: 12px;
            margin: 16px 0;
            border-radius: 4px;
        }
        
        .catatan-admin h4 {
            color: #1e40af;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .catatan-admin p {
            font-size: 12px;
            color: #64748b;
            margin: 8px 0;
        }
        
        .cta-button {
            text-align: center;
            margin: 20px 0;
        }
        
        .btn-cta {
            display: inline-block;
            @if($status === 'diterima')
                background-color: #059669;
            @else
                background-color: #dc2626;
            @endif
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 4px;
            font-weight: 500;
            font-size: 14px;
        }
        
        .email-footer {
            background-color: #f8fafc;
            border-top: 1px solid #e5e7eb;
            text-align: center;
            padding: 16px;
        }
        
        .email-footer p {
            font-size: 13px;
            color: #1e40af;
            font-weight: 500;
            margin-bottom: 4px;
        }
        
        .email-footer .subtitle {
            font-size: 12px;
            color: #64748b;
            font-weight: 400;
        }
        
        .footer-note {
            margin-top: 12px;
            font-size: 11px;
            color: #9ca3af;
            line-height: 1.4;
        }
        
        @media (max-width: 500px) {
            .email-container {
                margin: 12px;
                border-radius: 4px;
            }
            
            .email-body {
                padding: 20px 16px;
            }
            
            .email-header {
                padding: 16px 12px;
            }
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="email-header">
            <h1>{{ $companyName }}</h1>
            <p>Sistem Rekrutmen Online</p>
        </div>
        
        <div class="email-body">
            <div class="greeting">
                Halo {{ $user->name }},
            </div>
            
            <div class="message">
                Kami telah menyelesaikan proses verifikasi berkas lamaran Anda di {{ $companyName }}.
            </div>
            
            <div class="status-box">
                <h3>
                    @if($status === 'diterima')
                        🎉 Selamat! Berkas Anda DITERIMA
                    @else
                        ❌ Berkas Anda BELUM MEMENUHI SYARAT
                    @endif
                </h3>
                <p style="font-size: 13px; color: #64748b;">
                    @if($status === 'diterima')
                        Berkas yang Anda kirimkan telah memenuhi persyaratan dan telah diverifikasi oleh tim kami.
                    @else
                        Berkas yang Anda kirimkan belum memenuhi persyaratan yang telah ditentukan.
                    @endif
                </p>
            </div>

            @if($status === 'diterima' && $tglTesLapangan)
                <div class="jadwal-tes">
                    <h4>📅 Jadwal Tes Lapangan:</h4>
                    <div class="tanggal-tes">
                        {{ \Carbon\Carbon::parse($tglTesLapangan)->locale('id')->isoFormat('dddd, D MMMM YYYY') }}
                    </div>
                    <p style="font-size: 12px; color: #64748b; margin-top: 8px;">
                        <strong>Penting:</strong> Harap hadir tepat waktu dan bawa dokumen asli Anda.
                    </p>
                </div>
            @endif

            @if($catatan)
                <div class="catatan-admin">
                    <h4>Catatan dari Tim Rekrutmen:</h4>
                    <p>{{ $catatan }}</p>
                </div>
            @endif
            
            @if($status === 'diterima')
                <div class="next-steps">
                    <h4>Langkah Selanjutnya:</h4>
                    <ul>
                        @if($tglTesLapangan)
                            <li>Persiapkan diri untuk tes lapangan pada tanggal yang telah ditentukan</li>
                            <li>Bawa dokumen asli (KTP, ijazah, sertifikat) saat tes</li>
                            <li>Datang 15 menit sebelum waktu yang dijadwalkan</li>
                        @endif
                        <li>Anda akan dihubungi oleh tim kami untuk informasi lebih lanjut</li>
                        <li>Silakan pantau email dan nomor telepon Anda secara berkala</li>
                        <li>Pastikan kondisi fisik dan mental dalam keadaan prima</li>
                    </ul>
                </div>
            @else
                <div class="next-steps">
                    <h4>Saran untuk Anda:</h4>
                    <ul>
                        <li>Periksa kembali kelengkapan berkas yang dibutuhkan</li>
                        <li>Pastikan format dan kualitas dokumen sesuai ketentuan</li>
                        <li>Anda dapat mendaftar kembali setelah melengkapi berkas</li>
                        <li>Pantau lowongan terbaru di website kami</li>
                    </ul>
                </div>
            @endif

            <div class="cta-button">
                <a href="{{ route('pelamar.rekrutmen') }}" class="btn-cta">
                    Lihat Status Lamaran
                </a>
            </div>

            <div class="message">
                Terima kasih atas partisipasi Anda dalam proses rekrutmen di {{ $companyName }}. 
                @if($status === 'diterima')
                    Kami menantikan pertemuan dengan Anda di tes lapangan.
                @else
                    Semoga sukses untuk kesempatan selanjutnya!
                @endif
            </div>
        </div>
        
        <div class="email-footer">
            <p>{{ $companyName }}</p>
            <p class="subtitle">Tim Rekrutmen</p>
            
            <div class="footer-note">
                Email ini dikirim secara otomatis dari sistem rekrutmen kami.
                <br>
                Jika ada pertanyaan, silakan hubungi tim HR kami.
                <br>
                © {{ date('Y') }} {{ $companyName }}. All rights reserved.
            </div>
        </div>
    </div>
</body>
</html>
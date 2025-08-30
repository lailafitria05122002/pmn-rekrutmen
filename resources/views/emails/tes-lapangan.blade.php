<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Tes Lapangan</title>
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
            @if($type === 'lulus_tes_lapangan')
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
            @if($type === 'lulus_tes_lapangan')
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
            @if($type === 'lulus_tes_lapangan')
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
            @if($type === 'lulus_tes_lapangan')
                color: #059669;
            @else
                color: #dc2626;
            @endif
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 8px;
        }
        
        .nilai-container {
            text-align: center;
            margin: 16px 0;
            padding: 16px;
            @if($type === 'lulus_tes_lapangan')
                background: linear-gradient(135deg, #059669, #10b981);
            @else
                background: linear-gradient(135deg, #dc2626, #ef4444);
            @endif
            border-radius: 8px;
            color: white;
        }
        
        .nilai-score {
            font-size: 32px;
            font-weight: 600;
            margin-bottom: 4px;
        }
        
        .nilai-label {
            font-size: 14px;
            opacity: 0.9;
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
            font-size: 16px;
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

        .info-box {
            background-color: #f8fafc;
            border: 1px solid #e5e7eb;
            padding: 12px;
            margin: 16px 0;
            border-radius: 4px;
        }
        
        .info-box h4 {
            color: #1e40af;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .info-box p {
            font-size: 12px;
            color: #64748b;
            margin: 4px 0;
        }
        
        .cta-button {
            text-align: center;
            margin: 20px 0;
        }
        
        .btn-cta {
            display: inline-block;
            @if($type === 'lulus_tes_lapangan')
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
            <h1>{{ $companyName ?? 'PT. Company' }}</h1>
            <p>Sistem Rekrutmen Online</p>
        </div>
        
        <div class="email-body">
            <div class="greeting">
                Halo {{ $user->name ?? 'Pelamar' }},
            </div>
            
            <div class="message">
                Kami telah menyelesaikan penilaian tes lapangan Anda di {{ $companyName ?? 'PT. Company' }}.
            </div>
            
            <div class="status-box">
                <h3>
                    @if($type === 'lulus_tes_lapangan')
                        Selamat! Anda LULUS Tes Lapangan
                    @elseif($type === 'tidak_lulus_tes_lapangan')
                        Hasil Tes Lapangan - Tidak Lulus
                    @elseif($type === 'undangan_tes_lapangan')
                        Undangan Tes Lapangan
                    @endif
                </h3>
                <p style="font-size: 13px; color: #64748b;">
                    {{ $customMessage ?? 'Terima kasih telah mengikuti tes lapangan.' }}
                </p>
            </div>

            @if(isset($nilai) && $nilai)
                <div class="nilai-container">
                    <div class="nilai-score">{{ $nilai }}</div>
                    <div class="nilai-label">
                        Nilai Tes Lapangan
                        @if($type === 'lulus_tes_lapangan')
                            (LULUS)
                        @else
                            (TIDAK LULUS - Min: 70)
                        @endif
                    </div>
                </div>
            @endif

            @if(isset($tanggalTes) && $tanggalTes)
                <div class="info-box">
                    <h4>Informasi Tes:</h4>
                    <p><strong>Tanggal Tes:</strong> {{ $tanggalTes }}</p>
                    <p><strong>Peserta:</strong> {{ $user->name ?? '-' }}</p>
                    <p><strong>Email:</strong> {{ $user->email ?? '-' }}</p>
                </div>
            @endif

            @if($type === 'lulus_tes_lapangan' && isset($tglTesPengalaman) && $tglTesPengalaman)
                <div class="jadwal-tes">
                    <h4>Jadwal Tes Pengalaman:</h4>
                    <div class="tanggal-tes">
                        {{ \Carbon\Carbon::parse($tglTesPengalaman)->locale('id')->isoFormat('dddd, D MMMM YYYY') }}
                    </div>
                    <p style="font-size: 12px; color: #64748b; margin-top: 8px;">
                        <strong>Penting:</strong> Harap hadir tepat waktu dan bawa dokumen yang diperlukan.
                    </p>
                </div>
            @endif
            
            @if($type === 'lulus_tes_lapangan')
                <div class="next-steps">
                    <h4>Langkah Selanjutnya:</h4>
                    <ul>
                        <li>Anda akan dihubungi tim HR untuk jadwal tes pengalaman</li>
                        <li>Persiapkan dokumen dan pengalaman kerja yang relevan</li>
                        <li>Pastikan nomor telepon dan email aktif untuk komunikasi</li>
                        <li>Tunggu informasi lebih lanjut dalam 2-3 hari kerja</li>
                        <li>Pastikan kondisi fisik dan mental dalam keadaan prima</li>
                    </ul>
                </div>
            @elseif($type === 'tidak_lulus_tes_lapangan')
                <div class="next-steps">
                    <h4>Saran untuk Kedepan:</h4>
                    <ul>
                        <li>Tingkatkan skill dan pengalaman di bidang yang relevan</li>
                        <li>Pelajari lebih dalam mengenai industri perusahaan</li>
                        <li>Pantau lowongan kerja terbaru di website kami</li>
                        <li>Jangan ragu untuk melamar lagi di kesempatan mendatang</li>
                        <li>Tetap semangat untuk kesempatan selanjutnya</li>
                    </ul>
                </div>
            @elseif($type === 'undangan_tes_lapangan')
                <div class="next-steps">
                    <h4>Persiapan Tes Lapangan:</h4>
                    <ul>
                        <li>Datang 15 menit sebelum jadwal tes</li>
                        <li>Bawa dokumen identitas asli (KTP/SIM)</li>
                        <li>Kenakan pakaian yang rapi dan sopan</li>
                        <li>Persiapkan fisik dan mental dengan baik</li>
                        <li>Baca kembali job description posisi yang dilamar</li>
                    </ul>
                </div>
            @endif

            <div class="cta-button">
               <a href="{{ route('pelamar.rekrutmen') }}" class="btn-cta">
                    Lihat Status Lamaran
                </a>
            </div>

            <div class="message">
                Terima kasih atas partisipasi Anda dalam proses rekrutmen di {{ $companyName ?? 'PT. Company' }}. 
                @if($type === 'lulus_tes_lapangan')
                    Kami menantikan pertemuan dengan Anda di tes pengalaman.
                @elseif($type === 'tidak_lulus_tes_lapangan')
                    Semoga sukses untuk kesempatan selanjutnya!
                @else
                    Semoga berhasil dalam tes lapangan.
                @endif
            </div>
        </div>
        
        <div class="email-footer">
            <p>{{ $companyName ?? 'PT. Company' }}</p>
            <p class="subtitle">Tim Rekrutmen</p>
            
            <div class="footer-note">
                Email ini dikirim secara otomatis dari sistem rekrutmen kami.
                <br>
                Jika ada pertanyaan, silakan hubungi tim HR kami di {{ $companyEmail ?? 'hr@company.com' }} atau {{ $companyPhone ?? '+62 xxx-xxxx-xxxx' }}.
                <br>
                © {{ date('Y') }} {{ $companyName ?? 'PT. Company' }}. All rights reserved.
            </div>
        </div>
    </div>
</body>
</html>
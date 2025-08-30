<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Seleksi Karyawan</title>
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
            @if($keputusan === 'diterima')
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
            @if($keputusan === 'diterima')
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
        
        .result-box {
            @if($keputusan === 'diterima')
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
        
        .result-box h3 {
            @if($keputusan === 'diterima')
                color: #059669;
            @else
                color: #dc2626;
            @endif
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 8px;
        }
        
        .checkin-info {
            background-color: #eff6ff;
            border-left: 4px solid #3b82f6;
            padding: 16px;
            margin: 16px 0;
            border-radius: 4px;
        }
        
        .checkin-info h4 {
            color: #1e40af;
            font-size: 16px;
            font-weight: 600;
            margin-bottom: 8px;
        }
        
        .tanggal-masuk {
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
        
        .welcome-info {
            background-color: #eff6ff;
            border-left: 4px solid #3b82f6;
            padding: 12px;
            margin: 16px 0;
            border-radius: 4px;
        }
        
        .welcome-info h4 {
            color: #1e40af;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 8px;
        }
        
        .welcome-info ul {
            margin: 8px 0 0 16px;
            padding: 0;
        }
        
        .welcome-info li {
            font-size: 12px;
            color: #64748b;
            margin-bottom: 4px;
        }

        .alasan-box {
            background-color: #f8fafc;
            border: 1px solid #e5e7eb;
            padding: 12px;
            margin: 16px 0;
            border-radius: 4px;
        }
        
        .alasan-box h4 {
            color: #dc2626;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .alasan-box p {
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
            @if($keputusan === 'diterima')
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
            <p>Hasil Seleksi Karyawan</p>
        </div>
        
        <div class="email-body">
            <div class="greeting">
                Halo {{ $user->name }},
            </div>
            
            <div class="message">
                Terima kasih telah mengikuti seluruh rangkaian proses seleksi di {{ $companyName }}. Setelah melalui berbagai tahap evaluasi, kami telah mengambil keputusan final mengenai lamaran Anda.
            </div>
            
            <div class="result-box">
                <h3>
                    @if($keputusan === 'diterima')
                        🎉 SELAMAT! Anda DITERIMA
                    @else
                        😔 Mohon Maaf, Anda BELUM BERHASIL
                    @endif
                </h3>
                <p style="font-size: 13px; color: #64748b;">
                    @if($keputusan === 'diterima')
                        Selamat! Anda telah berhasil lolos dari seluruh tahap seleksi dan resmi diterima sebagai karyawan di {{ $companyName }}.
                    @else
                        Mohon maaf, setelah melalui pertimbangan menyeluruh, kami belum dapat menerima Anda pada kesempatan kali ini.
                    @endif
                </p>
            </div>

            @if($keputusan === 'diterima' && $tglCheckin)
                <div class="checkin-info">
                    <h4>📅 Tanggal Masuk Kerja Hari Pertama:</h4>
                    <div class="tanggal-masuk">
                        {{ \Carbon\Carbon::parse($tglCheckin)->locale('id')->isoFormat('dddd, D MMMM YYYY') }}
                    </div>
                    <p style="font-size: 12px; color: #64748b; margin-top: 8px;">
                        <strong>Penting:</strong> Harap hadir tepat waktu pada hari pertama kerja Anda.
                    </p>
                </div>
            @endif

            @if($alasan && $keputusan === 'ditolak')
                <div class="alasan-box">
                    <h4>Feedback untuk Anda:</h4>
                    <p>{{ $alasan }}</p>
                </div>
            @endif
            
            @if($keputusan === 'diterima')
                <div class="welcome-info">
                    <h4>Persiapan Hari Pertama:</h4>
                    <ul>
                        <li>Bawa fotokopi dan dokumen asli (KTP, Ijazah, Sertifikat)</li>
                        <li>Datang 30 menit sebelum jam kerja untuk orientasi</li>
                        <li>Berpakaian rapi dan sopan sesuai dress code perusahaan</li>
                        <li>Siapkan pas foto 4x6 sebanyak 2 lembar</li>
                        <li>Isi formulir karyawan baru yang akan diberikan HRD</li>
                    </ul>
                </div>
            @else
                <div class="welcome-info">
                    <h4>Terima kasih atas partisipasinya:</h4>
                    <ul>
                        <li>Kami menghargai waktu dan usaha yang telah Anda berikan</li>
                        <li>Semua data lamaran akan kami simpan untuk peluang di masa depan</li>
                        <li>Tetap pantau lowongan terbaru di website kami</li>
                        <li>Jangan menyerah untuk terus berkembang dan mencoba lagi</li>
                    </ul>
                </div>
            @endif

            <div class="cta-button">
                <a href="{{ route('pelamar.rekrutmen') }}" class="btn-cta">
                    Lihat Status Lamaran
                </a>
            </div>

            <div class="message">
                @if($keputusan === 'diterima')
                    Sekali lagi, selamat bergabung dengan keluarga besar {{ $companyName }}! Kami sangat menantikan kontribusi Anda dalam mengembangkan perusahaan.
                @else
                    Terima kasih atas minat Anda untuk bergabung dengan {{ $companyName }}. Tetap semangat dalam mencari peluang karir terbaik!
                @endif
            </div>
        </div>
        
        <div class="email-footer">
            <p>{{ $companyName }}</p>
            <p class="subtitle">Tim Human Resources</p>
            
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
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lamaran extends Model
{
    use HasFactory;

    const STATUS_MENUNGGU = 'menunggu';
    const STATUS_DITERIMA = 'diterima';
    const STATUS_DITOLAK = 'ditolak';
    const STATUS_PROSES = 'proses';

    const VERIFIKASI_BELUM = 'belum';
    const VERIFIKASI_DITERIMA = 'diterima';
    const VERIFIKASI_DITOLAK = 'ditolak';

    protected $fillable = [
        'user_id',
        'lowongan_id',
        'status',
        'alasan_penolakan',
        'status_verifikasi', 
        'catatan_admin',
        'nilai_teslapangan',
        'tgl_teslapangan',
        'ket_lapangan',
        'berkas_nilai',
        'nilai_tespengalaman',
        'tgl_tespengalaman',
        'ket_pengalaman',
        'nilai_akhir',
        'tgl_interview',
        'ket_interview',
        'ket_approval',
        'tgl_checkin'
    ];

    protected $casts = [
        'nilai_teslapangan' => 'decimal:2',
        'nilai_tespengalaman' => 'decimal:2',
        'nilai_akhir' => 'decimal:2',
        'tgl_teslapangan' => 'date',
        'tgl_tespengalaman' => 'date',
        'tgl_interview' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();
        
        static::creating(function ($lamaran) {
            if (empty($lamaran->status)) {
                $lamaran->status = self::STATUS_MENUNGGU;
            }
            if (empty($lamaran->status_verifikasi)) {
                $lamaran->status_verifikasi = self::VERIFIKASI_BELUM;
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function lowongan()
    {
        return $this->belongsTo(Lowongan::class);
    }

    public function isMenunggu()
    {
        return $this->status === self::STATUS_MENUNGGU;
    }

    public function isDiterima()
    {
        return $this->status === self::STATUS_DITERIMA;
    }

    public function isDitolak()
    {
        return $this->status === self::STATUS_DITOLAK;
    }

    public function isProses()
    {
        return $this->status === self::STATUS_PROSES;
    }

    public function isDiterimaVerifikasi()
    {
        return $this->status_verifikasi === self::VERIFIKASI_DITERIMA;
    }

    public function isDitolakVerifikasi()
    {
        return $this->status_verifikasi === self::VERIFIKASI_DITOLAK;
    }

    public function isBelumDiverifikasi()
    {
        return $this->status_verifikasi === self::VERIFIKASI_BELUM;
    }

    public function sudahTestLapangan()
    {
        return !is_null($this->nilai_teslapangan);
    }

    public function sudahTestPengalaman()
    {
        return !is_null($this->nilai_tespengalaman);
    }

    public function sudahInterview()
    {
        return !is_null($this->nilai_akhir);
    }

    public function siapUntukTestLapangan()
    {
        return $this->isDiterimaVerifikasi() && !$this->sudahTestLapangan();
    }

    public function siapUntukTestPengalaman()
    {
        return $this->isDiterimaVerifikasi() && $this->sudahTestLapangan() && !$this->sudahTestPengalaman();
    }

    public function siapUntukInterview()
    {
        return $this->isDiterimaVerifikasi() && $this->sudahTestLapangan() && $this->sudahTestPengalaman() && !$this->sudahInterview();
    }

    public function siapUntukApproval()
    {
        return $this->isDiterimaVerifikasi() && $this->sudahTestLapangan() && $this->sudahTestPengalaman() && $this->sudahInterview() && $this->isMenunggu();
    }

    public function scopeMenunggu($query)
    {
        return $query->where('status', self::STATUS_MENUNGGU);
    }

    public function scopeDiterima($query)
    {
        return $query->where('status', self::STATUS_DITERIMA);
    }

    public function scopeDitolak($query)
    {
        return $query->where('status', self::STATUS_DITOLAK);
    }

    public function scopeProses($query)
    {
        return $query->where('status', self::STATUS_PROSES);
    }

    public function scopeVerifikasiDiterima($query)
    {
        return $query->where('status_verifikasi', self::VERIFIKASI_DITERIMA);
    }

    public function scopeVerifikasiDitolak($query)
    {
        return $query->where('status_verifikasi', self::VERIFIKASI_DITOLAK);
    }

    public function scopeBelumDiverifikasi($query)
    {
        return $query->where('status_verifikasi', self::VERIFIKASI_BELUM);
    }

    public function scopeSiapTestLapangan($query)
    {
        return $query->verifikasiDiterima()->whereNull('nilai_teslapangan');
    }

    public function scopeSiapTestPengalaman($query)
    {
        return $query->verifikasiDiterima()->whereNotNull('nilai_teslapangan')->whereNull('nilai_tespengalaman');
    }

    public function scopeSiapInterview($query)
    {
        return $query->verifikasiDiterima()->whereNotNull('nilai_teslapangan')->whereNotNull('nilai_tespengalaman')->whereNull('nilai_akhir');
    }

    public function scopeSiapApproval($query)
    {
        return $query->verifikasiDiterima()->whereNotNull('nilai_teslapangan')->whereNotNull('nilai_tespengalaman')->whereNotNull('nilai_akhir')->menunggu();
    }

    public function getStatusDisplayAttribute()
    {
        return match($this->status) {
            self::STATUS_MENUNGGU => 'Menunggu',
            self::STATUS_DITERIMA => 'Diterima',
            self::STATUS_DITOLAK => 'Ditolak',
            self::STATUS_PROSES => 'Dalam Proses',
            default => 'Unknown'
        };
    }

    public function getStatusVerifikasiDisplayAttribute()
    {
        return match($this->status_verifikasi) {
            self::VERIFIKASI_BELUM => 'Belum Diverifikasi',
            self::VERIFIKASI_DITERIMA => 'Diverifikasi - Diterima',
            self::VERIFIKASI_DITOLAK => 'Diverifikasi - Ditolak',
            default => 'Unknown'
        };
    }

    public function getTahapRekrutmenAttribute()
    {
        if ($this->isDitolakVerifikasi() || $this->isDitolak()) {
            return 'Ditolak';
        }

        if ($this->isDiterima()) {
            return 'Diterima';
        }

        if ($this->isBelumDiverifikasi()) {
            return 'Verifikasi Berkas';
        }

        if ($this->siapUntukTestLapangan()) {
            return 'Tes Lapangan';
        }

        if ($this->siapUntukTestPengalaman()) {
            return 'Tes Pengalaman';
        }

        if ($this->siapUntukInterview()) {
            return 'Interview';
        }

        if ($this->siapUntukApproval()) {
            return 'Approval';
        }

        return 'Selesai';
    }

    public function getNilaiGabunganAttribute()
    {
        if ($this->nilai_teslapangan && $this->nilai_tespengalaman) {
            return round(($this->nilai_teslapangan + $this->nilai_tespengalaman) / 2, 2);
        }
        return 0;
    }

    public function updateStatus($newStatus, $reason = null)
    {
        $this->status = $newStatus;
        if ($reason && in_array($newStatus, [self::STATUS_DITOLAK])) {
            $this->alasan_penolakan = $reason;
        }
        $this->save();
    }

    public function updateStatusVerifikasi($newStatus, $note = null)
    {
        $this->status_verifikasi = $newStatus;
        if ($note) {
            $this->catatan_admin = $note;
        }
        $this->save();
    }

    public function getProgressRekrutmen()
    {
        if ($this->isDitolakVerifikasi() || $this->isDitolak()) {
            return 0;
        }

        if ($this->isDiterima()) {
            return 100;
        }

        $progress = 0;
        
        if ($this->isDiterimaVerifikasi()) {
            $progress += 20; 
        }
        
        if ($this->sudahTestLapangan()) {
            $progress += 20; 
        }
        
        if ($this->sudahTestPengalaman()) {
            $progress += 20; 
        }

        if ($this->sudahInterview()) {
            $progress += 20;
        }

        return $progress;
    }

    public function getRekomendasiAttribute()
    {
        $nilaiGabungan = $this->nilai_gabungan;
        
        if ($nilaiGabungan >= 85) {
            return 'sangat_direkomendasikan';
        } elseif ($nilaiGabungan >= 75) {
            return 'direkomendasikan';
        } elseif ($nilaiGabungan >= 65) {
            return 'cukup_direkomendasikan';
        } else {
            return 'tidak_direkomendasikan';
        }
    }

    public function getRekomendasiDisplayAttribute()
    {
        return match($this->rekomendasi) {
            'sangat_direkomendasikan' => 'Sangat Direkomendasikan',
            'direkomendasikan' => 'Direkomendasikan',
            'cukup_direkomendasikan' => 'Cukup Direkomendasikan',
            'tidak_direkomendasikan' => 'Tidak Direkomendasikan',
            default => 'Belum Dinilai'
        };
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Laporan extends Model
{
    public const MENUNGGU = 'Menunggu Verifikasi';
    public const DISETUJUI = 'Dipublikasikan';
    public const DITOLAK = 'Ditolak';
    public const SELESAI = 'Selesai';

    /**
     * Kunci tab verifikasi TU => status di database.
     */
    public const TAB_STATUS = [
        'menunggu' => self::MENUNGGU,
        'disetujui' => self::DISETUJUI,
        'ditolak' => self::DITOLAK,
        'selesai' => self::SELESAI,
    ];

    protected $table = 'laporan';

    protected $primaryKey = 'id_laporan';

    protected $fillable = [
        'id_user',
        'jenis_laporan',
        'nama_barang',
        'warna_barang',
        'nama_pelapor',
        'kontak',
        'lokasi_kejadian',
        'tanggal_kejadian',
        'waktu_kejadian',
        'deskripsi',
        'status',
        'alasan_penolakan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_kejadian' => 'date',
        ];
    }

    public function pelapor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_user', 'id');
    }

    public function foto(): HasMany
    {
        return $this->hasMany(
            FotoLaporan::class,
            'id_laporan',
            'id_laporan'
        );
    }

    public function konfirmasiKepemilikan(): HasMany
    {
        return $this->hasMany(
            KonfirmasiKepemilikan::class,
            'id_laporan',
            'id_laporan'
        );
    }

    /**
     * Label status untuk tampilan TU.
     */
    public function getStatusLabelAttribute(): string
    {
        return $this->status === self::DISETUJUI
            ? 'Disetujui'
            : $this->status;
    }

    /**
     * Nomor WhatsApp dalam format internasional untuk wa.me.
     */
    public function getWhatsappNumberAttribute(): string
    {
        $digits = preg_replace('/\D/', '', (string) $this->kontak);

        return str_starts_with($digits, '0')
            ? '62' . substr($digits, 1)
            : $digits;
    }
}

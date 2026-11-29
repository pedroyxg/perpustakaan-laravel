<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Peminjaman extends Model
{
    protected $table = 'peminjamans';

    protected $fillable = [
        'anggota_id', 'buku_id', 'petugas_id', 'tgl_pinjam', 'tgl_jatuh_tempo',
        'tgl_kembali', 'denda', 'status', 'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tgl_pinjam' => 'date',
            'tgl_jatuh_tempo' => 'date',
            'tgl_kembali' => 'date',
            'denda' => 'integer',
        ];
    }

    public function anggota(): BelongsTo
    {
        return $this->belongsTo(Anggota::class);
    }

    public function buku(): BelongsTo
    {
        return $this->belongsTo(Buku::class);
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }

    public function scopeAktif(Builder $query): Builder
    {
        return $query->where('status', 'dipinjam');
    }

    public function scopeTerlambat(Builder $query): Builder
    {
        return $query->where('status', 'dipinjam')->whereDate('tgl_jatuh_tempo', '<', today());
    }

    /** Hitung denda: jumlah hari terlambat x tarif per hari. */
    public static function hitungDenda($jatuhTempo, $tglAkhir): int
    {
        $jatuh = Carbon::parse($jatuhTempo)->startOfDay();
        $akhir = Carbon::parse($tglAkhir)->startOfDay();

        if ($akhir->lte($jatuh)) {
            return 0;
        }

        $hari = (int) $jatuh->diffInDays($akhir);

        return $hari * (int) config('perpustakaan.denda_per_hari');
    }

    /** Denda saat ini: berdasarkan tgl_kembali, atau hari ini bila belum kembali. */
    public function dendaSaatIni(): int
    {
        return self::hitungDenda($this->tgl_jatuh_tempo, $this->tgl_kembali ?? today());
    }

    public function isTerlambat(): bool
    {
        return $this->status === 'dipinjam'
            && $this->tgl_jatuh_tempo->copy()->startOfDay()->lt(today());
    }
}

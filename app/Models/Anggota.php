<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Anggota extends Model
{
    protected $fillable = [
        'user_id', 'nomor_anggota', 'nama', 'alamat', 'telepon', 'status', 'tgl_daftar',
    ];

    protected function casts(): array
    {
        return ['tgl_daftar' => 'date'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function peminjamans(): HasMany
    {
        return $this->hasMany(Peminjaman::class);
    }

    public function isAktif(): bool
    {
        return $this->status === 'aktif';
    }

    /** Buat nomor anggota berikutnya, contoh: AGT0006 */
    public static function nomorBerikutnya(): string
    {
        $terakhir = (int) static::max('id');

        do {
            $terakhir++;
            $nomor = 'AGT'.str_pad((string) $terakhir, 4, '0', STR_PAD_LEFT);
        } while (static::where('nomor_anggota', $nomor)->exists());

        return $nomor;
    }
}

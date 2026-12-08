<?php

namespace App\Models;

use App\Models\RiwayatPembatalanKajian;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kajian extends Model
{
    protected $fillable = [
        'tempat_id',
        'created_by',
        'judul',
        'pemateri',
        'waktu_mulai',
        'kuota_total',
        'kuota_tersedia',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'waktu_mulai' => 'datetime',
            'kuota_total' => 'integer',
            'kuota_tersedia' => 'integer',
        ];
    }

    public function tempat(): BelongsTo
    {
        return $this->belongsTo(Tempat::class, 'tempat_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function validasis(): HasMany
    {
        return $this->hasMany(ValidasiKajian::class, 'kajian_id');
    }

    public function riwayatPembatalans(): HasMany
    {
        return $this->hasMany(RiwayatPembatalanKajian::class, 'kajian_id');
    }

    public function pendaftarans(): HasMany
    {
        return $this->hasMany(PendaftaranKajian::class);
    }

    public function daftarPesertas(): HasMany
    {
        return $this->hasMany(DaftarPeserta::class);
    }
}

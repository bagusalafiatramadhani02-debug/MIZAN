<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CheckinKajian extends Model
{
    protected $table = 'checkin_kajians';

    protected $fillable = [
        'daftar_peserta_id',
        'petugas_id',
        'waktu_checkin',
    ];

    protected function casts(): array
    {
        return [
            'waktu_checkin' => 'datetime',
        ];
    }

    public function peserta(): BelongsTo
    {
        return $this->belongsTo(DaftarPeserta::class, 'daftar_peserta_id');
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }
}

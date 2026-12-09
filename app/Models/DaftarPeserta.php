<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class DaftarPeserta extends Model
{
    protected $fillable = [
        'pendaftaran_id',
        'kajian_id',
        'nama_peserta',
        'jenis_kelamin',
        'is_hadir',
    ];

    protected function casts(): array
    {
        return [
            'is_hadir' => 'boolean',
        ];
    }

    public function pendaftaran(): BelongsTo
    {
        return $this->belongsTo(PendaftaranKajian::class, 'pendaftaran_id');
    }

    public function kajian(): BelongsTo
    {
        return $this->belongsTo(Kajian::class);
    }

    public function checkin(): HasOne
    {
        return $this->hasOne(CheckinKajian::class, 'daftar_peserta_id');
    }
}

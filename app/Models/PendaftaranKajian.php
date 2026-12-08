<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PendaftaranKajian extends Model
{
    protected $fillable = [
        'kode_booking',
        'kajian_id',
        'user_id',
        'jumlah_peserta',
        'status',
    ];

    public function kajian(): BelongsTo
    {
        return $this->belongsTo(Kajian::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function peserta(): HasMany
    {
        return $this->hasMany(DaftarPeserta::class, 'pendaftaran_id');
    }
}

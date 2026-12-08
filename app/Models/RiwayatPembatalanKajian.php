<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiwayatPembatalanKajian extends Model
{
    protected $fillable = ['kajian_id', 'dibatalkan_oleh', 'alasan', 'waktu_batal'];

    protected function casts(): array
    {
        return ['waktu_batal' => 'datetime'];
    }

    public function kajian(): BelongsTo
    {
        return $this->belongsTo(Kajian::class, 'kajian_id');
    }

    public function pelaku(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dibatalkan_oleh');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ValidasiKajian extends Model
{
    protected $fillable = ['kajian_id', 'validator_id', 'status_keputusan', 'catatan'];

    public function kajian(): BelongsTo
    {
        return $this->belongsTo(Kajian::class, 'kajian_id');
    }

    public function validator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'validator_id');
    }
}

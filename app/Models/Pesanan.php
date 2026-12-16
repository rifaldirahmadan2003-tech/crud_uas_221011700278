<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pesanan extends Model
{
    protected $table = 'pesanans';

    protected $fillable = [
        'nama_pemesan',
        'email',
        'no_hp',
        'merchandise_id',
        'jumlah',
        'catatan',
        'status',
    ];

    // Relasi pesanan dengan merchandise
    public function merchandise(): BelongsTo
    {
        return $this->belongsTo(Merchandise::class, 'merchandise_id');
    }
}
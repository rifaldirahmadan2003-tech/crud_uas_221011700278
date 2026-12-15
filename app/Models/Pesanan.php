<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Merchandise;

class Pesanan extends Model
{
    protected $fillable = [
        'nama_pemesan',
        'email',
        'no_hp',
        'merchandise_id',
        'jumlah',
        'catatan',
        'status',
    ];

    public function merchandise()
    {
        return $this->belongsTo(Merchandise::class);
    }
}

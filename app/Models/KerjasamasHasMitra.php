<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KerjasamasHasMitra extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'kerjasama_id',
        'mitra_id',
    ];

    // public $timestamps = false;
}

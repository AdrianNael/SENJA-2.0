<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JenisMitra extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        "status_aktif",
    ];

    public $timestamps = false;

    public function mitra() : HasMany {
        return $this->hasMany(Mitra::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Negara extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'lat',
        'lon'
    ];

    public $timestamps = false;

    public function kerjasama() : HasMany {
        return $this->hasMany(Kerjasama::class);
    }
}

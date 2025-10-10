<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Mitra extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'jenis_mitra_id',
    ];

    public $timestamps = false;

    public function kerjasama(): BelongsToMany
    {
        return $this->belongsToMany(Kerjasama::class, "kerjasamas_has_mitras");
    }

    public function jenisMitra(): BelongsTo
    {
        return $this->belongsTo(JenisMitra::class);
    }
}

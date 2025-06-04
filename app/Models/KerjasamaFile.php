<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KerjasamaFile extends Model
{
    use HasFactory;

    protected $fillable = [
        "file_name",
        "hash_name",
        "kerjasama_id",
    ];

    public function kerjasama() : BelongsTo {
        return $this->belongsTo(Kerjasama::class);
    }
}

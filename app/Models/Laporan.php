<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Laporan extends Model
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

    public function uploadedBy() : BelongsToMany {
        return $this->belongsToMany(FungsiDirektorat::class, "upload_laporan_trails");
    }
}

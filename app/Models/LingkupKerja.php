<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LingkupKerja extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'parent_id'
    ];

    public function kerjasama() : HasMany {
        return $this->hasMany(Kerjasama::class);
    }

    public function parent() :BelongsTo {
        return $this->belongsTo(LingkupKerja::class, 'parent_id', 'id')->with('parent');
    }

    public function child() : HasMany {
        return $this->hasMany(LingkupKerja::class, 'parent_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class FungsiDirektorat extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'nama'
    ];

    public $timestamps = false;

    public function employees() : HasMany {
        return $this->hasMany(Employee::class);
    }

    public function uploadedFile() : BelongsToMany {
        return $this->belongsToMany(FungsiDirektorat::class, "table_pivot");
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TipeForm extends Model
{
    use HasFactory;

    protected $fillable = [
        "nama",
    ];

    public $timestamps= false;

    public function form() : HasMany {
        return $this->hasMany(Form::class);
    }
}

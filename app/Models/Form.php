<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Form extends Model
{
    use HasFactory;

    protected $fillable = [
        "nama",
        "url",
        "tipe_form_id",
    ];

    public function tipeForm() : BelongsTo {
        return $this->belongsTo(TipeForm::class);
    }
}

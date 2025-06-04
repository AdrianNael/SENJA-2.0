<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pic extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'kerjasama_id',
        'employee_id',
    ];

    // public $timestamps = false;
}

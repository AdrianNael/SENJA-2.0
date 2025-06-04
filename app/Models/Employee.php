<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Notifications\Notifiable;

class Employee extends Model
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'nama',
        'username',
        'email',
        'nip',
        'phone',
        'status_user_id',
        'fungsi_direktorat_id',
        'role_id',
    ];

    public $timestamps = false;

    public function kerjasama() : BelongsToMany {
        return $this->belongsToMany(Kerjasama::class,'pics');
    }

    public function status() : BelongsTo {
        return $this->belongsTo(StatusUser::class);
    }

    public function fungsi() : BelongsTo {
        return $this->belongsTo(FungsiDirektorat::class);
    }

    public function role() : BelongsTo {
        return $this->belongsTo(Role::class);
    }

    public function laporan() : HasMany {
        return $this->hasMany(Laporan::class);
    }
}

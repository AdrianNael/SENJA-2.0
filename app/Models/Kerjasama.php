<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Notifications\Notifiable;

class Kerjasama extends Model
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'parent_id',
        'tipe_kerjasama_id',
        'status_kerjasama_id',
        "status_dokumen_id",
        'lingkup_kerja_id',
        'nilai_kontrak',
        'nomor_dokumen',
        'judul_dokumen',
        'tgl_mulai',
        'tgl_selesai',
        'mitra_id',
        'negara_id',
    ];

    public function employee(): BelongsToMany
    {
        return $this->belongsToMany(Employee::class, 'pics')->orderByPivot('id');
    }

    public function statusKerjasama(): BelongsTo
    {
        return $this->belongsTo(StatusKerjasama::class, 'status_kerjasama_id');
    }

    public function tipeKerjasama(): BelongsTo
    {
        return $this->belongsTo(TipeKerjasama::class, "tipe_kerjasama_id");
    }

    public function lingkupKerja(): BelongsTo
    {
        return $this->belongsTo(LingkupKerja::class)->with("parent");
    }

    public function negara(): BelongsTo
    {
        return $this->belongsTo(Negara::class);
    }

    public function mitra(): BelongsToMany
    {
        return $this->belongsToMany(Mitra::class, "kerjasamas_has_mitras");
    }

    public function statusDokumen(): BelongsTo
    {
        return $this->belongsTo(statusDokumen::class);
    }

    public function laporan(): HasMany
    {
        return $this->hasMany(Laporan::class);
    }

    public function kerjasamaFile(): HasMany
    {
        return $this->hasMany(KerjasamaFile::class);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Kerjasama::class, 'parent_id', 'id');
    }

    public function child(): HasMany
    {
        return $this->hasMany(Kerjasama::class, 'parent_id');
    }
}

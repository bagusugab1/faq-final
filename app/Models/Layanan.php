<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Layanan extends Model
{
    protected $guarded = ['id'];

    /**
     * Relasi ke Unit Kerja (satu layanan milik satu unit kerja)
     */
    public function unitKerja(): BelongsTo
    {
        return $this->belongsTo(UnitKerja::class, 'unit_kerja_id');
    }

    /**
     * Relasi ke SubLayanan (satu layanan punya banyak sub-layanan)
     */
    public function subLayanans(): HasMany
    {
        return $this->hasMany(SubLayanan::class, 'layanan_id');
    }

    /**
     * Cascade delete ke SubLayanan (dan FAQ di dalamnya)
     */
    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($layanan) {
            // Hapus semua sub-layanan beserta FAQ di dalamnya
            foreach ($layanan->subLayanans as $subLayanan) {
                $subLayanan->delete(); // di model SubLayanan juga harus ada cascade delete ke FAQ
            }
        });
    }
}

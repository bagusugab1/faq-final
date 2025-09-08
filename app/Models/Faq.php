<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Faq extends Model
{
    // ✅ masukkan semua kolom yg bisa diisi
    protected $fillable = [
        'question',
        'answer',
        'unit_kerja_id',
        'layanan_id',
        'sub_layanan_id',
    ];

    /**
     * FAQ milik satu sub-layanan
     */
    public function subLayanan(): BelongsTo
    {
        return $this->belongsTo(SubLayanan::class, 'sub_layanan_id');
    }

    /**
     * FAQ milik satu layanan
     */
    public function layanan(): BelongsTo
    {
        return $this->belongsTo(Layanan::class, 'layanan_id');
    }

    /**
     * FAQ milik satu unit kerja
     */
    public function unitKerja(): BelongsTo
    {
        return $this->belongsTo(UnitKerja::class, 'unit_kerja_id');
    }
}

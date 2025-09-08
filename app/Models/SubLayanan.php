<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SubLayanan extends Model
{
    // Biarkan semua kolom bisa diisi kecuali id, atau gunakan $fillable jika ingin lebih spesifik
    protected $guarded = ['id'];
    // Jika ingin lebih ketat: 
    // protected $fillable = ['nama_sub_layanan', 'layanan_id'];

    /**
     * Relasi ke Layanan (satu sub-layanan milik satu layanan)
     */
    public function layanan(): BelongsTo
    {
        return $this->belongsTo(Layanan::class, 'layanan_id');
    }

    /**
     * Relasi ke FAQ (satu sub-layanan punya banyak FAQ)
     */
    public function faqs(): HasMany
    {
        return $this->hasMany(Faq::class, 'sub_layanan_id');
    }
}

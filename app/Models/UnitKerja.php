<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class UnitKerja extends Model
{
    protected $fillable = [
        'nama_unit_kerja',
        'foto_ketua_unit',
        'deskripsi'
    ];

    // Relasi: satu unit kerja punya banyak layanan
    public function layanans(): HasMany
    {
        return $this->hasMany(Layanan::class, 'unit_kerja_id');
    }

    // Relasi: satu unit kerja bisa punya banyak FAQ
    public function faqs(): HasMany
    {
        return $this->hasMany(Faq::class, 'unit_kerja_id');
    }
}

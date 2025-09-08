<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PageView extends Model
{
    protected $fillable = ['page', 'ip', 'cookie_id']; // sesuaikan dengan migration
    public $timestamps = true; // gunakan created_at sebagai tanggal
}

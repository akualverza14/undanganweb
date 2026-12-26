<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Template extends Model
{
    protected $fillable = [
        'nama', 'slug', 'kategori', 'thumbnail',
        'deskripsi', 'link_demo', 'pengaturan_warna_font', 'is_active'
    ];

    protected $casts = [
        'pengaturan_warna_font' => 'array',
        'is_active' => 'boolean',
    ];

    public function catalog()
    {
        return $this->hasOne(Catalog::class);
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Catalog extends Model
{
    protected $fillable = [
        'template_id', 'judul', 'deskripsi', 'harga', 'gambar', 'urutan', 'is_active'
    ];

    public function template()
    {
        return $this->belongsTo(Template::class);
    }
}
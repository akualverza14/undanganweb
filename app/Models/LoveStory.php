<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LoveStory extends Model
{
    protected $fillable = ['invitation_id', 'judul', 'periode', 'isi', 'urutan'];
    public function invitation() { return $this->belongsTo(Invitation::class); }
}
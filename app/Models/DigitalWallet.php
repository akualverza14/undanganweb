<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DigitalWallet extends Model
{
    protected $fillable = ['invitation_id', 'penyedia', 'no_rekening', 'atas_nama'];
    public function invitation() { return $this->belongsTo(Invitation::class); }
}
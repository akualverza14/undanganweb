<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Guest extends Model
{
    protected $fillable = ['invitation_id', 'nama', 'no_hp', 'kode_unik', 'status_kirim'];
    protected $casts = ['status_kirim' => 'boolean'];

    public function invitation() { return $this->belongsTo(Invitation::class); }
    public function rsvp() { return $this->hasOne(Rsvp::class); }
    public function wish() { return $this->hasOne(Wish::class); }
}
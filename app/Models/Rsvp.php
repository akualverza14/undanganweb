<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rsvp extends Model
{
    protected $fillable = ['invitation_id', 'guest_id', 'nama_tamu', 'status_kehadiran', 'jumlah_orang'];
    public function invitation() { return $this->belongsTo(Invitation::class); }
    public function guest() { return $this->belongsTo(Guest::class); }
}
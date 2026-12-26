<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvitationEvent extends Model
{
    protected $fillable = ['invitation_id', 'jenis', 'tanggal', 'jam', 'alamat', 'link_maps'];
    public function invitation() { return $this->belongsTo(Invitation::class); }
}
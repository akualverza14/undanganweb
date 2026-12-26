<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvitationGallery extends Model
{
    protected $fillable = ['invitation_id', 'foto', 'urutan'];
    public function invitation() { return $this->belongsTo(Invitation::class); }
}
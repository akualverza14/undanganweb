<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuotaHistory extends Model
{
    protected $fillable = ['user_id', 'admin_id', 'jumlah', 'jenis', 'keterangan'];

    public function user() { return $this->belongsTo(User::class); }
    public function admin() { return $this->belongsTo(User::class, 'admin_id'); }
}
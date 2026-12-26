<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_code',
        'user_id',
        'invitation_id',
        'template_id',
        'base_price',
        'unique_code',
        'amount',
        'payment_proof',
        'paid_at',
        'status',
        'approved_at',
    ];

    protected $casts = [
        'base_price' => 'integer',
        'unique_code' => 'integer',
        'amount' => 'integer',
        'paid_at' => 'datetime',
        'approved_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function invitation()
    {
        return $this->belongsTo(Invitation::class);
    }

    public function template()
    {
        return $this->belongsTo(Template::class);
    }
}
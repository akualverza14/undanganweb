<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Invitation extends Model
{
    protected $fillable = [
        'user_id',
        'template_id',
        'slug',
        'is_active',
        'tayang_mulai',
        'tayang_berakhir',
        'nama_lengkap_pria',
        'panggilan_pria',
        'ortu_pria',
        'foto_pria',
        'nama_lengkap_wanita',
        'panggilan_wanita',
        'ortu_wanita',
        'foto_wanita',
        'thumbnail',
        'link_musik',
        'guest_token',
        'guest_token_active',
        'created_by',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'guest_token_active' => 'boolean',
        'tayang_mulai' => 'datetime',
        'tayang_berakhir' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function template(): BelongsTo
    {
        return $this->belongsTo(Template::class, 'template_id');
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class, 'invitation_id');
    }

    public function events(): HasMany
    {
        return $this->hasMany(InvitationEvent::class, 'invitation_id');
    }

    public function galleries(): HasMany
    {
        return $this->hasMany(InvitationGallery::class, 'invitation_id')->orderBy('urutan');
    }

    public function loveStories(): HasMany
    {
        return $this->hasMany(LoveStory::class, 'invitation_id')->orderBy('urutan');
    }

    public function wallets(): HasMany
    {
        return $this->hasMany(DigitalWallet::class, 'invitation_id');
    }

    public function guests(): HasMany
    {
        return $this->hasMany(Guest::class, 'invitation_id');
    }

    public function rsvps(): HasMany
    {
        return $this->hasMany(Rsvp::class, 'invitation_id');
    }

    public function wishes(): HasMany
    {
        return $this->hasMany(Wish::class, 'invitation_id');
    }

    public function isExpired(): bool
    {
        if (! $this->tayang_berakhir) {
            return false;
        }

        return Carbon::parse($this->tayang_berakhir)->isPast();
    }

    public function getJudulUndanganAttribute(): string
    {
        $pria = trim((string) ($this->panggilan_pria ?: $this->nama_lengkap_pria));
        $wanita = trim((string) ($this->panggilan_wanita ?: $this->nama_lengkap_wanita));

        if ($pria !== '' || $wanita !== '') {
            return trim($pria . ' & ' . $wanita, ' &');
        }

        return (string) (optional($this->template)->nama ?? 'Undangan Digital');
    }
}

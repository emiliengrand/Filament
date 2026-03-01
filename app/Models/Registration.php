<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class Registration extends Model
{
    use HasFactory, Notifiable;

    public const STATUS_INVITED = 'INVITED';
    public const STATUS_REGISTERED = 'REGISTERED';
    public const STATUS_CANCELLED = 'CANCELLED';

    protected $fillable = [
        'event_id',
        'parent_registration_id',
        'invite_token',
        'guest_name',
        'guest_email',
        'status',
        'is_attending',
        'dietary_info',
        'email_sent_at',
        'registered_at',
    ];

    protected $casts = [
        'is_attending' => 'boolean',
        'email_sent_at' => 'datetime',
        'registered_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (self $registration) {
            $registration->invite_token ??= (string) Str::uuid();
        });
    }

    public function routeNotificationForMail(): ?string
    {
        return $this->guest_email;
    }

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function parent()
    {
        return $this->belongsTo(self::class, 'parent_registration_id');
    }

    public function children()
    {
        return $this->hasMany(self::class, 'parent_registration_id');
    }

    public function isChild(): bool
    {
        return ! is_null($this->parent_registration_id);
    }
}
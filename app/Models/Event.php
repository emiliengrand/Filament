<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'description',
        'date_start',
        'date_end',
        'location',
        'max_participants',
        'max_guests_per_registration',
        'is_public',
        'cover_image',
    ];

    protected $casts = [
        'date_start' => 'datetime',
        'date_end' => 'datetime',
        'is_public' => 'boolean',
        'max_participants' => 'integer',
        'max_guests_per_registration' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }


    public function attendingSeatsCount(): int
    {
        return (int) $this->registrations()
            ->where('status', Registration::STATUS_REGISTERED)
            ->where('is_attending', true)
            ->count();
    }


    public function remainingCapacity(): ?int
    {
        if (is_null($this->max_participants)) {
            return null;
        }

        return max(0, $this->max_participants - $this->attendingSeatsCount());
    }
}
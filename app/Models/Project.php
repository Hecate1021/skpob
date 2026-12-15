<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'title',
        'description',
        'image_path',
        'event_date',
        'registration_start',
        'registration_end',
        'status'
    ];

    // Cast the dates to Carbon objects automatically
    protected $casts = [
        'event_date' => 'date',
        'registration_start' => 'date',
        'registration_end' => 'date',
    ];

    // Everyone who signed up for this event
    public function registrations()
    {
        return $this->hasMany(EventRegistration::class);
    }

    // True while the registration window is open (today is inside it)
    public function isRegistrationOpen(): bool
    {
        if ($this->status === 'completed') {
            return false;
        }

        if (! $this->registration_start || ! $this->registration_end) {
            return false;
        }

        return today()->betweenIncluded($this->registration_start, $this->registration_end);
    }

    // True when this user already joined the event
    public function isRegisteredBy(?User $user): bool
    {
        if (! $user) {
            return false;
        }

        return $this->registrations()->where('user_id', $user->id)->exists();
    }

    // Human readable registration period, e.g. "Dec 01, 2026 to Dec 14, 2026"
    public function registrationWindowLabel(): string
    {
        if (! $this->registration_start || ! $this->registration_end) {
            return 'No registration period set';
        }

        if ($this->registration_start->isSameDay($this->registration_end)) {
            return 'Only on ' . $this->registration_start->format('F d, Y');
        }

        return $this->registration_start->format('M d, Y') . ' to ' . $this->registration_end->format('M d, Y');
    }
}

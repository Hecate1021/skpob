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

    // Keep the stored status in step with the event date
    protected static function booted(): void
    {
        static::saving(function (Project $project) {
            $project->attributes['status'] = $project->deriveStatus();
        });
    }

    // Everyone who signed up for this event
    public function registrations()
    {
        return $this->hasMany(EventRegistration::class);
    }

    /**
     * Status from the event date:
     * before the date = upcoming, on the date = ongoing, after = completed.
     */
    public function deriveStatus(): string
    {
        if (! $this->event_date) {
            return $this->attributes['status'] ?? 'upcoming';
        }

        $today = today();

        if ($this->event_date->lt($today)) {
            return 'completed';
        }

        if ($this->event_date->isSameDay($today)) {
            return 'ongoing';
        }

        return 'upcoming';
    }

    // The status shown on every page. It never goes stale.
    public function getStatusAttribute(): string
    {
        return $this->deriveStatus();
    }

    public function isUpcoming(): bool
    {
        return $this->status === 'upcoming';
    }

    public function isOngoing(): bool
    {
        return $this->status === 'ongoing';
    }

    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    // True while the registration window is open (today is inside it)
    public function isRegistrationOpen(): bool
    {
        // A finished event never takes registrations
        if ($this->isCompleted()) {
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

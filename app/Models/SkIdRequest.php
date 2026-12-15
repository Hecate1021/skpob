<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SkIdRequest extends Model
{
    protected $fillable = [
        'user_id', 'first_name', 'middle_name', 'last_name', 'suffix',
        'dob', 'gender', 'blood_type', 'address', 'contact_number',
        'emergency_contact_name', 'emergency_contact_number',
        'id_photo_path', 'signature_path', 'status', 'remarks',
        'emergency_contact_address',
    ];

    protected $casts = [
        'dob' => 'date',
    ];

    // A request belongs to a specific user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Official ID number printed on the card and inside the QR code (e.g. SKPOB-26-0001)
    public function idNumber(): string
    {
        return 'SKPOB-' . $this->created_at->format('y') . '-' . str_pad($this->id, 4, '0', STR_PAD_LEFT);
    }

    // Find the ID record from the text the QR scanner reads
    public static function findByQrPayload(string $payload): ?self
    {
        $code = strtoupper(preg_replace('/\s+/', '', trim($payload)));

        if (! preg_match('/^SKPOB-(\d{2})-(\d{4})$/', $code, $matches)) {
            return null;
        }

        $request = static::find((int) $matches[2]);

        if (! $request || $request->created_at->format('y') !== $matches[1]) {
            return null;
        }

        return $request;
    }
}

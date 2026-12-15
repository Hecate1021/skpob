<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\SkIdRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class SkIdController extends Controller
{
    // Page for the SK ID details. Youth are sent here right after registration.
    public function create()
    {
        $user = Auth::user();

        // A youth with an active request cannot apply again
        $active = SkIdRequest::where('user_id', $user->id)
            ->whereIn('status', ['pending', 'approved', 'printed'])
            ->latest()
            ->first();

        if ($active) {
            return redirect()->route('dashboard');
        }

        // Show the last rejected request so the youth can correct it
        $skId = SkIdRequest::where('user_id', $user->id)
            ->where('status', 'rejected')
            ->latest()
            ->first();

        return view('sk_id.apply', compact('skId'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'emergency_contact_name' => 'required|string|max:255',
            'emergency_contact_number' => 'required|string|max:20',
            'emergency_contact_address' => 'required|string|max:255',
            'id_photo' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'signature_file' => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
            'signature_data' => 'nullable|string',
        ]);

        $validator->after(function ($validator) use ($request) {
            $hasFile = $request->hasFile('signature_file');
            $data = (string) $request->input('signature_data', '');

            if (! $hasFile && ! str_starts_with($data, 'data:image/png;base64,')) {
                $validator->errors()->add('signature', 'Please upload or draw your signature.');
            }
        });

        $validator->validate();

        $file = $request->file('id_photo');
        $filename = time() . '_id_' . Auth::id() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('uploads/sk_ids/photos'), $filename);
        $photoPath = 'uploads/sk_ids/photos/' . $filename;

        // Save the signature in the public folder
        $signaturePath = $this->saveSignature($request);

        // Auto-fills personal data from the User table into the ID Request
        $user = Auth::user();

        $data = [
            'first_name' => $user->first_name,
            'last_name' => $user->last_name,
            'dob' => $user->dob,
            'gender' => $user->gender,
            'address' => $user->address,
            'contact_number' => $user->contact_number,
            'emergency_contact_name' => $request->emergency_contact_name,
            'emergency_contact_number' => $request->emergency_contact_number,
            'emergency_contact_address' => $request->emergency_contact_address,
            'id_photo_path' => $photoPath,
            'signature_path' => $signaturePath,
            'status' => 'pending',
        ];

        // Stop duplicate records: reuse an active request if it already exists
        $existing = SkIdRequest::where('user_id', $user->id)
            ->whereIn('status', ['pending', 'approved', 'printed'])
            ->latest()
            ->first();

        if ($existing) {
            $existing->update($data);

            return redirect()->route('dashboard')->with('success', 'SK ID application updated successfully!');
        }

        SkIdRequest::create($data + ['user_id' => $user->id]);

        return redirect()->route('dashboard')->with('success', 'SK ID application submitted successfully!');
    }

    // Store an uploaded or drawn signature into public/uploads/sk_ids/signatures
    private function saveSignature(Request $request): ?string
    {
        $dir = public_path('uploads/sk_ids/signatures');

        if (! is_dir($dir)) {
            mkdir($dir, 0755, true);
        }

        if ($request->hasFile('signature_file')) {
            $file = $request->file('signature_file');
            $filename = time() . '_sig_' . Auth::id() . '.' . $file->getClientOriginalExtension();
            $file->move($dir, $filename);

            return 'uploads/sk_ids/signatures/' . $filename;
        }

        $data = (string) $request->input('signature_data', '');

        if (str_starts_with($data, 'data:image/png;base64,')) {
            $base64 = substr($data, strlen('data:image/png;base64,'));
            $bytes = base64_decode($base64, true);

            if ($bytes !== false && strlen($bytes) < 2 * 1024 * 1024) {
                $filename = time() . '_sig_' . Auth::id() . '.png';
                file_put_contents($dir . '/' . $filename, $bytes);

                return 'uploads/sk_ids/signatures/' . $filename;
            }
        }

        return null;
    }

    public function requestReplacement(Request $request)
    {
        $existingId = SkIdRequest::where('user_id', Auth::id())
            ->whereIn('status', ['approved', 'printed'])
            ->latest()
            ->first();

        if ($existingId) {
            // Revert status to pending and flag it as a replacement for the admin
            $existingId->update([
                'status' => 'pending',
                'remarks' => 'LOST ID REPLACEMENT REQUESTED'
            ]);

            return back()->with('success', 'Your replacement request has been submitted to the admin.');
        }

        return back()->with('error', 'No active SK ID found to replace.');
    }

    public function update(Request $request)
    {
        $skId = SkIdRequest::where('user_id', Auth::id())->latest()->first();

        if (! $skId) {
            return back()->with('error', 'No active SK ID application found to update.');
        }

        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'dob' => 'required|date|before:today',
            'gender' => 'required|in:Male,Female',
            'address' => 'required|string',
            'contact_number' => 'required|string|max:20',
            'emergency_contact_name' => 'required|string|max:255',
            'emergency_contact_number' => 'required|string|max:20',
            'id_photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'signature_file' => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
            'signature_data' => 'nullable|string',
            'emergency_contact_address' => 'required|string|max:255',
        ]);

        // Handle new photo upload if provided
        if ($request->hasFile('id_photo')) {
            $file = $request->file('id_photo');
            $filename = time() . '_id_' . Auth::id() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/sk_ids/photos'), $filename);
            $skId->id_photo_path = 'uploads/sk_ids/photos/' . $filename;
        }

        // Handle a new uploaded or drawn signature
        $signaturePath = $this->saveSignature($request);
        if ($signaturePath) {
            $skId->signature_path = $signaturePath;
        }

        // Update other fields
        $skId->fill($request->except(['id_photo', 'signature_file', 'signature_data']));

        // SECURITY: If the ID was already approved or printed, changing details requires re-approval
        if (in_array($skId->status, ['approved', 'printed']) && $skId->isDirty()) {
            $skId->status = 'pending';
            $skId->remarks = 'User updated their details. Requires re-verification.';
        }

        $skId->save();

        return back()->with('success', 'SK ID details updated successfully.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Registration;
use App\Notifications\NewRegistrationNotification;
use App\Notifications\RegistrationNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class RegistrationController extends Controller
{
    public function create(Event $event)
    {
        abort_unless($event->is_public, 404);

        return view('registrations.create', compact('event'));
    }

    public function store(Request $request, Event $event)
    {
        abort_unless($event->is_public, 404);

        $maxGuests = max(0, (int) ($event->max_guests_per_registration ?? 0));

        $validated = $request->validate([
            'guest_name' => ['required', 'string', 'max:255'],
            'guest_email' => [
                'required',
                'email:rfc,dns',
                'max:255',
                Rule::unique('registrations', 'guest_email')
                    ->where(fn ($q) => $q->where('event_id', $event->id)),
            ],
            'is_attending' => ['required', 'boolean'],
            'dietary_info' => ['nullable', 'string', 'max:2000'],
            'guests_count' => ['nullable', 'integer', 'min:0', 'max:' . $maxGuests],
        ], [
            'guest_email.unique' => 'Cet email est déjà inscrit à cet événement.',
        ]);

        $guestsCount = (int) ($validated['guests_count'] ?? 0);
        $isAttending = (bool) $validated['is_attending'];

        if (!$isAttending) {
            $guestsCount = 0;
        }

        if ($isAttending && !is_null($event->max_participants)) {
            $neededSeats = 1 + $guestsCount;
            $remaining = $event->remainingCapacity();

            if (!is_null($remaining) && $remaining < $neededSeats) {
                return back()
                    ->withInput()
                    ->with('error', "Désolé, il ne reste que {$remaining} place(s).");
            }
        }

        $parent = DB::transaction(function () use ($event, $validated, $isAttending, $guestsCount) {
            $registration = $event->registrations()->create([
                'guest_name' => $validated['guest_name'],
                'guest_email' => $validated['guest_email'],
                'status' => $isAttending ? Registration::STATUS_REGISTERED : Registration::STATUS_CANCELLED,
                'is_attending' => $isAttending,
                'dietary_info' => $validated['dietary_info'] ?? null,
                'registered_at' => now(),
            ]);

            for ($i = 0; $i < $guestsCount; $i++) {
                $event->registrations()->create([
                    'parent_registration_id' => $registration->id,
                    'guest_name' => null,
                    'guest_email' => null,
                    'status' => Registration::STATUS_REGISTERED,
                    'is_attending' => true,
                    'registered_at' => now(),
                ]);
            }

            return $registration;
        });

        $event->user?->notify(new NewRegistrationNotification($parent));

        if (!empty($parent->guest_email)) {
            $parent->notify(new RegistrationNotification($parent));
            $parent->forceFill(['email_sent_at' => now()])->save();
        }

        return back()->with('success', 'Inscription enregistrée ✅');
    }

    public function invite(string $token)
    {
        $registration = Registration::query()
            ->with('event')
            ->where('invite_token', $token)
            ->firstOrFail();

        return view('registrations.invite', compact('registration'));
    }

    public function rsvpYes(Request $request, string $token)
    {
        $registration = Registration::query()
            ->with('event')
            ->where('invite_token', $token)
            ->firstOrFail();

        $event = $registration->event;

        if ($event && !is_null($event->max_participants)) {
            $remaining = $event->remainingCapacity();

            if (!is_null($remaining) && $remaining < 1) {
                return back()->with('error', "Désolé, l'événement est complet.");
            }
        }

        $registration->update([
            'status' => Registration::STATUS_REGISTERED,
            'is_attending' => true,
            'registered_at' => now(),
        ]);

        $event?->user?->notify(new NewRegistrationNotification($registration));

        if (!empty($registration->guest_email)) {
            $registration->notify(new RegistrationNotification($registration));
            $registration->forceFill(['email_sent_at' => now()])->save();
        }

        return redirect()
            ->route('invites.show', $token)
            ->with('success', 'Merci, ta présence est confirmée ✅');
    }

    public function rsvpNo(Request $request, string $token)
    {
        $registration = Registration::query()
            ->with('event')
            ->where('invite_token', $token)
            ->firstOrFail();

        $registration->update([
            'status' => Registration::STATUS_CANCELLED,
            'is_attending' => false,
            'registered_at' => now(),
        ]);

        $registration->event?->user?->notify(new NewRegistrationNotification($registration));

        if (!empty($registration->guest_email)) {
            $registration->notify(new RegistrationNotification($registration));
            $registration->forceFill(['email_sent_at' => now()])->save();
        }

        return redirect()
            ->route('invites.show', $token)
            ->with('success', 'Merci, ta réponse a bien été enregistrée ❌');
    }

    public function cancel(string $token)
    {
        $registration = Registration::query()
            ->where('invite_token', $token)
            ->first();

        if (!$registration) {
            return view('registrations.cancel-confirmed', ['error' => "Inscription introuvable."]);
        }

        if ($registration->status === Registration::STATUS_CANCELLED) {
            return view('registrations.cancel-confirmed', ['error' => "Cette inscription est déjà annulée."]);
        }

        DB::transaction(function () use ($registration) {
            $registration->update([
                'status' => Registration::STATUS_CANCELLED,
                'is_attending' => false,
            ]);

            $registration->children()->update([
                'status' => Registration::STATUS_CANCELLED,
                'is_attending' => false,
            ]);
        });

        return view('registrations.cancel-confirmed', ['error' => null]);
    }
}
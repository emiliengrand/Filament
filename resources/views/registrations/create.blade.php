@extends('layouts.app')

@section('title', 'Inscription - ' . $event->title)

@section('content')
<div class="max-w-2xl">
    <div class="mb-12">
        <p class="text-xs font-semibold tracking-widest text-gray-400 uppercase">Formulaire</p>
        <h1 class="mt-2 text-4xl font-bold text-gray-100">Inscription</h1>
        <p class="mt-4 text-gray-400">
            Événement : <span class="font-semibold text-gray-100">{{ $event->title }}</span>
        </p>
    </div>

    @if(session('success'))
        <div class="mb-8 border border-gray-800 p-6">
            <p class="text-sm text-green-400">{{ session('success') }}</p>
        </div>
    @endif

    @if(session('error'))
        <div class="mb-8 border border-gray-800 p-6">
            <p class="text-sm text-red-400">{{ session('error') }}</p>
        </div>
    @endif

    <form action="{{ route('registrations.store', $event->slug) }}" method="POST" class="space-y-6">
        @csrf

        <div>
            <label class="block text-sm font-medium text-gray-300 mb-2" for="guest_name">Nom</label>
            <input
                id="guest_name"
                type="text"
                name="guest_name"
                value="{{ old('guest_name') }}"
                autocomplete="name"
                class="w-full border border-gray-700 bg-gray-950 px-4 py-3 text-gray-100 focus:border-gray-600 focus:ring-0"
                required
            >
            @error('guest_name')
                <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-300 mb-2" for="guest_email">Email</label>
            <input
                id="guest_email"
                type="email"
                name="guest_email"
                value="{{ old('guest_email') }}"
                autocomplete="email"
                class="w-full border border-gray-700 bg-gray-950 px-4 py-3 text-gray-100 focus:border-gray-600 focus:ring-0"
                required
            >
            @error('guest_email')
                <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <p class="block text-sm font-medium text-gray-300 mb-2">Présence</p>
            <div class="flex gap-6">
                <label class="inline-flex items-center gap-2 text-gray-200">
                    <input type="radio" name="is_attending" value="1" {{ old('is_attending', '1') === '1' ? 'checked' : '' }}>
                    <span>Je viens</span>
                </label>
                <label class="inline-flex items-center gap-2 text-gray-200">
                    <input type="radio" name="is_attending" value="0" {{ old('is_attending') === '0' ? 'checked' : '' }}>
                    <span>Je ne viens pas</span>
                </label>
            </div>
            @error('is_attending')
                <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
            @enderror
        </div>

        @php($maxGuests = (int) ($event->max_guests_per_registration ?? 0))

        @if($maxGuests > 0)
        <div>
            <label class="block text-sm font-medium text-gray-300 mb-2" for="guests_count">
                Accompagnants (0 à {{ $maxGuests }})
            </label>
            <input
                id="guests_count"
                type="number"
                min="0"
                max="{{ $maxGuests }}"
                name="guests_count"
                value="{{ old('guests_count', 0) }}"
                class="w-full border border-gray-700 bg-gray-950 px-4 py-3 text-gray-100 focus:border-gray-600 focus:ring-0"
            >
            <p class="mt-2 text-xs text-gray-400">
                Note : si vous choisissez “Je ne viens pas”, les accompagnants seront ignorés.
            </p>
            @error('guests_count')
                <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
            @enderror
        </div>
        @endif

        <div>
            <label class="block text-sm font-medium text-gray-300 mb-2" for="dietary_info">
                Contraintes alimentaires (optionnel)
            </label>
            <textarea
                id="dietary_info"
                name="dietary_info"
                rows="3"
                class="w-full border border-gray-700 bg-gray-950 px-4 py-3 text-gray-100 focus:border-gray-600 focus:ring-0"
                placeholder="Ex: végétarien, sans gluten, allergies..."
            >{{ old('dietary_info') }}</textarea>
            @error('dietary_info')
                <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
            @enderror
        </div>

        <button
            type="submit"
            class="inline-flex items-center justify-center bg-white px-8 py-3 text-sm font-semibold text-black hover:bg-gray-300 transition"
        >
            Confirmer l'inscription
        </button>
    </form>
</div>
@endsection
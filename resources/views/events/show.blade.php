@extends('layouts.app')

@section('title', $event->title)

@section('content')
<div class="">
    {{-- Breadcrumb --}}
    <div class="mb-12">
        <a href="{{ route('events.index') }}" class="text-sm text-gray-400 hover:text-white transition">
            Retour aux événements
        </a>
    </div>

    <div class="grid gap-12 lg:grid-cols-3">
        {{-- COLONNE PRINCIPALE --}}
        <div class="lg:col-span-2">
            {{-- Hero image --}}
            @php
                $imageUrl = !empty($event->cover_image)
                    ? asset('storage/' . $event->cover_image)
                    : 'https://images.unsplash.com/photo-1528605248644-14dd04022da1?auto=format&fit=crop&w=1600&q=60';
            @endphp

            <div class="overflow-hidden">
                <img src="{{ $imageUrl }}"
                     alt="{{ $event->title }}"
                     class="w-full h-96 object-cover">
            </div>

            <p class="mt-8 text-xs font-semibold tracking-widest text-lime-300 uppercase">
                {{ $event->date_start?->format('d/m/Y') ?? 'Date à venir' }}
            </p>

            <h1 class="mt-3 text-5xl font-bold text-gray-100">
                {{ $event->title }}
            </h1>

            <p class="mt-6 text-gray-400 leading-relaxed text-lg">
                {{ $event->description }}
            </p>

        </div>

        {{-- SIDEBAR --}}
        <aside class="lg:col-span-1">
            <div>
                <h3 class="text-lg font-bold text-gray-100 mb-6">Inscription</h3>

                <p class="text-sm text-gray-400 mb-6">
                    Réserve ta place pour cet événement en quelques secondes.
                </p>

                <a href="{{ route('registrations.create', $event->slug) }}"
                   class="block w-full bg-lime-300 text-black text-center py-4 font-medium hover:bg-lime-700 transition">
                    S'inscrire
                </a>
            </div>

            <div class="mt-12 grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <p class="text-xs font-semibold tracking-widest text-gray-400 uppercase mb-2">Lieu</p>
                    <p class="text-gray-100 font-semibold">{{ $event->location ?? 'Lieu à définir' }}</p>
                </div>

                <div>
                    <p class="text-xs font-semibold tracking-widest text-gray-400 uppercase mb-2">Capacité</p>

                    @if(!is_null($event->max_participants))
                        @php
                            $used = $event->registrations()
                                ->where('status', 'REGISTERED')
                                ->where('is_attending', true)
                                ->count();

                            $remaining = max($event->max_participants - $used, 0);
                        @endphp

                        <p class="text-gray-100 font-semibold">
                            {{ $remaining }} / {{ $event->max_participants }} places restantes
                        </p>
                    @else
                        <p class="text-gray-400 font-semibold">Illimité</p>
                    @endif
                </div>
            </div>
        </aside>
    </div>
</div>
@endsection
@extends('layouts.app')

@section('content')
<div class="">
    <div class="mb-12">
        <h1 class="mt-2 text-5xl font-bold text-gray-100">Liste des événements</h1>
    </div>

    @if($events->count() === 0)
        <div class="py-12 text-center">
            <p class="text-lime-300">Pas d'événement disponible</p>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-10">
            @foreach($events as $event)
                <div class="bg-stone-900 border border-lime-300 overflow-hidden">
                    @php
                        $imageUrl = !empty($event->cover_image)
                            ? asset('storage/' . $event->cover_image)
                            : 'https://images.unsplash.com/photo-1521737604893-d14cc237f11d?auto=format&fit=crop&w=1200&q=60';
                    @endphp

                    <a href="{{ route('events.show', $event->slug) }}" class="block group">
                        {{-- IMAGE SANS PADDING --}}
                        <div class="overflow-hidden">
                            <img src="{{ $imageUrl }}"
                                 alt="{{ $event->title }}"
                                 class="w-full h-48 object-cover">
                        </div>

                        {{-- CONTENU AVEC PADDING --}}
                        <div class="px-3 pt-3 pb-9">
                            <div class="flex items-center justify-between text-xs font-semibold tracking-widest uppercase">
                            <span class="text-lime-300">
                                {{ $event->date_start?->format('d/m/Y') ?? 'Date à venir' }}
                            </span>

                            <span class="text-gray-400">
                                {{ $event->location ?? 'Lieu à définir' }}
                            </span>
                        </div>

                            <h2 class="mt-3 text-2xl font-bold text-gray-100 group-hover:text-white transition">
                                {{ $event->title }}
                            </h2>

                            <p class="mt-4 text-sm text-gray-400 leading-relaxed">
                                {{ Str::limit($event->description, 120) }}
                            </p>

                            <div class="mt-6 flex items-center text-sm">
                                <span class="inline-block bg-lime-300 px-4 py-2 text-xs font-semibold text-black transition hover:bg-lime-700">
                                    En savoir plus
                                </span>
                            </div>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
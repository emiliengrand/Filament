@extends('layouts.app')

@section('title', 'Accueil - MyEvents')

@section('content')

{{-- Hero Section --}}
<section class="mb-20 mt-16">
    <div class="max-w-4xl">

        <h1 class="text-7xl font-bold text-gray-100 leading-tight">
            Créez et planifiez des événements
        </h1>

        <p class="mt-8 text-lg text-gray-400 leading-relaxed">
            Créez et planifiez des événements simplement.
            Avec MyEvents, créer un événement n'a jamais été aussi simple. 
        </p>

        <div class="mt-10 flex items-center gap-4">
            <a href="{{ url('/events') }}"
               class="inline-flex items-center justify-center bg-lime-300 px-8 py-3 text-sm font-semibold text-black hover:bg-lime-700 transition">
                Voir les événements
            </a>
        </div>
    </div>
</section>

@endsection
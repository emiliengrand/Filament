@extends('layouts.app')

@section('title', 'Annulation inscription')

@section('content')
<div class="max-w-2xl mx-auto py-24 text-center">
    @if($error)
        <p class="text-xs font-semibold tracking-widest text-gray-400 uppercase mb-4">Erreur</p>
        <h1 class="text-5xl font-bold text-gray-100 mb-6">Annulation impossible</h1>
        <p class="text-gray-400 text-lg">{{ $error }}</p>
    @else
        <p class="text-xs font-semibold tracking-widest text-gray-400 uppercase mb-4">Confirmation</p>
        <h1 class="text-5xl font-bold text-gray-100 mb-6">Inscription annulée</h1>
        <p class="text-gray-400 text-lg">Votre inscription a bien été annulée.</p>
    @endif

    <div class="mt-12">
        <a href="{{ route('events.index') }}"
           class="inline-flex items-center justify-center bg-black px-8 py-3 text-sm font-semibold text-white hover:bg-gray-800 transition">
            Retour aux événements
        </a>
    </div>
</div>
@endsection
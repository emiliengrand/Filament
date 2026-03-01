<?php

namespace App\Http\Controllers;

use App\Models\Event;

class EventController extends Controller
{
    public function home()
    {
        $events = Event::query()
            ->where('is_public', true)
            ->orderByDesc('date_start')
            ->limit(6)
            ->get();

        return view('home', compact('events'));
    }

    public function index()
    {
        $events = Event::query()
            ->where('is_public', true)
            ->orderByDesc('date_start')
            ->paginate(12);

        return view('events.index', compact('events'));
    }

    public function show(Event $event)
    {
        abort_unless($event->is_public, 404);

        return view('events.show', compact('event'));
    }
}
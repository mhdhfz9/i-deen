<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\MarkingSection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(Request $request): View
    {
        $events = Event::query()
            ->orderBy('event_date', 'desc')
            ->orderBy('name')
            ->paginate(5)
            ->withQueryString();

        return view('events.index', compact('events'));
    }

    public function create(): View
    {
        return view('events.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'event_date' => ['required', 'date'],
        ]);

        $event = $request->user()->events()->create($validated);

        return redirect()
            ->route('events.setup.hub', $event)
            ->with('status', __('Program disimpan. Sila tetapkan pemarkahan untuk setiap kategori dan juri.'));
    }

    public function destroy(Request $request, Event $event): RedirectResponse
    {
        abort_unless($request->user()->isAdmin(), 403);

        // Jadual marking_sections tiada cascade FK, buang secara manual dahulu.
        MarkingSection::where('event_id', $event->id)->delete();

        $eventName = $event->name;
        $event->delete();

        return redirect()
            ->route('events.index')
            ->with('status', __('Program ":name" telah dibuang.', ['name' => $eventName]));
    }
}

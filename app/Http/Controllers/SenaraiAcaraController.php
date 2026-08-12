<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SenaraiAcaraController extends Controller
{
    public function show(Request $request, Event $event): View|RedirectResponse
    {
        $judgeSlot = $request->session()->get('judge_slot.'.$event->id);
        if (! in_array($judgeSlot, ['juri_1', 'juri_2'], true)) {
            return redirect()
                ->route('judge.select.show', $event)
                ->with('status', 'Sila pilih Juri 1 atau Juri 2 dahulu.');
        }

        return view('senarai-acara', [
            'event' => $event,
            'judgeSlot' => $judgeSlot,
        ]);
    }
}

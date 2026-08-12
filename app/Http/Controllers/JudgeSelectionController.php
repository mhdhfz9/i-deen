<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\JudgeSlotPresence;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JudgeSelectionController extends Controller
{
    public function show(Request $request, Event $event): View
    {
        $currentJudge = $request->session()->get($this->sessionKey($event));

        return view('events.pilih-juri', [
            'event' => $event,
            'currentJudge' => $currentJudge,
            'presenceBySlot' => $this->presenceBySlot($event),
        ]);
    }

    public function store(Request $request, Event $event): RedirectResponse
    {
        $validated = $request->validate([
            'judge_slot' => 'required|in:juri_1,juri_2',
        ]);

        $request->session()->put($this->sessionKey($event), $validated['judge_slot']);

        return redirect()
            ->route('senarai-acara', $event)
            ->with('status', 'Peranan '.strtoupper(str_replace('_', ' ', $validated['judge_slot'])).' dipilih.');
    }

    public function heartbeat(Request $request, Event $event): JsonResponse
    {
        $validated = $request->validate([
            'judge_slot' => ['required', 'in:juri_1,juri_2'],
        ]);

        $this->touchPresence($event, $request->user()->id, $validated['judge_slot']);

        return response()->json([
            'presence' => $this->presenceBySlot($event),
        ]);
    }

    public function presence(Request $request, Event $event): JsonResponse
    {
        return response()->json([
            'presence' => $this->presenceBySlot($event),
        ]);
    }

    private function sessionKey(Event $event): string
    {
        return 'judge_slot.'.$event->id;
    }

    private function touchPresence(Event $event, int $userId, string $judgeSlot): void
    {
        JudgeSlotPresence::query()->updateOrCreate(
            [
                'event_id' => $event->id,
                'judge_slot' => $judgeSlot,
                'user_id' => $userId,
            ],
            [
                'last_seen_at' => now(),
            ]
        );
    }

    /**
     * @return array<string, array<int, array{id: int, name: string}>>
     */
    private function presenceBySlot(Event $event): array
    {
        $rows = JudgeSlotPresence::query()
            ->with('user:id,name')
            ->where('event_id', $event->id)
            ->where('last_seen_at', '>=', now()->subSeconds(4))
            ->orderByDesc('last_seen_at')
            ->get();

        $presence = [
            'juri_1' => [],
            'juri_2' => [],
        ];

        foreach ($rows as $row) {
            if ($row->user) {
                $presence[$row->judge_slot][] = [
                    'id' => $row->user->id,
                    'name' => $row->user->name,
                ];
            }
        }

        return $presence;
    }
}

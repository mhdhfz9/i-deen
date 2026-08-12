<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\MarkingCriterion;
use App\Support\MarkingStorageKategori;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class MarkingCriterionController extends Controller
{
    public function store(Request $request, Event $event, string $kategori): RedirectResponse
    {
        $judgeSlot = $this->resolveJudgeSlot($request, $event);
        abort_if($judgeSlot === null, 403);

        $storageKategori = MarkingStorageKategori::key($kategori);

        $validated = $request->validate([
            'bahagian' => 'required|string|in:lagu,lirik',
            'perkara_dihakimi' => 'required|string|max:65535',
            'wajaran' => 'required|integer|min:1|max:1000',
        ]);

        $maxSort = (int) MarkingCriterion::query()
            ->where('event_id', $event->id)
            ->where('kategori', $storageKategori)
            ->where('judge_slot', $judgeSlot)
            ->where('bahagian', $validated['bahagian'])
            ->max('sort_order');

        MarkingCriterion::create([
            'event_id' => $event->id,
            'kategori' => $storageKategori,
            'judge_slot' => $judgeSlot,
            'bahagian' => $validated['bahagian'],
            'perkara_dihakimi' => $validated['perkara_dihakimi'],
            'wajaran' => $validated['wajaran'],
            'sort_order' => $maxSort + 1,
        ]);

        return back()->with('success', 'Perkara dihakimi ditambah.');
    }

    public function update(Request $request, Event $event, string $kategori, MarkingCriterion $criterion): RedirectResponse
    {
        $judgeSlot = $this->resolveJudgeSlot($request, $event);
        abort_if($judgeSlot === null, 403);
        $storageKategori = MarkingStorageKategori::key($kategori);
        $this->assertCriterionBelongs($event, $storageKategori, $judgeSlot, $criterion);

        $validated = $request->validate([
            'perkara_dihakimi' => 'required|string|max:65535',
            'wajaran' => 'required|integer|min:1|max:1000',
        ]);

        $criterion->update([
            'perkara_dihakimi' => $validated['perkara_dihakimi'],
            'wajaran' => $validated['wajaran'],
        ]);

        return redirect()
            ->route('pemarkahan.show', ['event' => $event, 'kategori' => $kategori])
            ->with('success', 'Perkara dihakimi dikemas kini.');
    }

    public function destroy(Request $request, Event $event, string $kategori, MarkingCriterion $criterion): RedirectResponse
    {
        $judgeSlot = $this->resolveJudgeSlot($request, $event);
        abort_if($judgeSlot === null, 403);
        $storageKategori = MarkingStorageKategori::key($kategori);
        $this->assertCriterionBelongs($event, $storageKategori, $judgeSlot, $criterion);

        $criterion->delete();

        return back()->with('success', 'Perkara dihakimi dipadam.');
    }

    private function resolveJudgeSlot(Request $request, Event $event): ?string
    {
        $slot = $request->session()->get('judge_slot.'.$event->id);

        return in_array($slot, ['juri_1', 'juri_2'], true) ? $slot : null;
    }

    private function assertCriterionBelongs(Event $event, string $kategori, string $judgeSlot, MarkingCriterion $criterion): void
    {
        abort_unless(
            $criterion->event_id === $event->id
            && $criterion->kategori === $kategori
            && $criterion->judge_slot === $judgeSlot,
            404
        );
    }
}

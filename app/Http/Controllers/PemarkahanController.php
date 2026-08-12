<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\MarkingCriterion;
use App\Models\MarkingCriterionValue;
use App\Models\MarkingSection;
use App\Models\MarkingSectionValue;
use App\Models\Participant;
use App\Support\MarkingStorageKategori;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PemarkahanController extends Controller
{
    /**
     * @var array<string, string>
     */
    private const KATEGORI = [
        'tilawah-negeri' => 'Tilawah Negeri',
        'tilawah-puspen' => 'Tilawah Puspen',
        'hafazan-negeri' => 'Hafazan Negeri',
        'hafazan-puspen' => 'Hafazan Puspen',
        'lagu-ketuhanan' => 'Lagu Ketuhanan',
    ];

    /**
     * Kategori yang menggunakan pendaftaran peserta (individu).
     *
     * @var list<string>
     */
    private const KATEGORI_WITH_PARTICIPANTS = [
        'tilawah-negeri', 'tilawah-puspen',
        'hafazan-negeri', 'hafazan-puspen',
    ];

    /**
     * Peta kategori pemarkahan kepada kategori pendaftaran peserta/kumpulan
     * (jika berbeza). Contoh: pemarkahan 'lagu-ketuhanan' menggunakan kumpulan
     * yang didaftar di bawah 'kumpulan-lagu-ketuhanan'.
     *
     * @var array<string, string>
     */
    private const PARTICIPANT_KATEGORI_MAP = [
        'lagu-ketuhanan' => 'kumpulan-lagu-ketuhanan',
    ];

    private function participantKategoriFor(string $scoringKategori): string
    {
        return self::PARTICIPANT_KATEGORI_MAP[$scoringKategori] ?? $scoringKategori;
    }

    public function show(Request $request, Event $event, string $kategori): View|RedirectResponse
    {
        $label = self::KATEGORI[$kategori] ?? null;
        abort_if($label === null, 404);

        $judgeSlot = $this->resolveJudgeSlot($request, $event);
        if ($judgeSlot === null) {
            return redirect()
                ->route('judge.select.show', $event)
                ->with('status', 'Sila pilih Juri 1 atau Juri 2 dahulu.');
        }

        $storageKategori = MarkingStorageKategori::key($kategori);
        $setupUrl = route('events.setup.show', [$event, $judgeSlot, $storageKategori]);

        if (in_array($kategori, self::KATEGORI_WITH_PARTICIPANTS, true)) {
            $criteria = MarkingCriterion::query()
                ->where('event_id', $event->id)
                ->where('kategori', $storageKategori)
                ->where('judge_slot', $judgeSlot)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get();

            $sections = MarkingSection::query()
                ->where('event_id', $event->id)
                ->where('kategori', $storageKategori)
                ->where('judge_slot', $judgeSlot)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get();

            $sectionData = $sections->map(function (MarkingSection $section) use ($criteria): array {
                return [
                    'section_key' => $section->section_key,
                    'label' => $section->label,
                    'max_markah' => $section->max_markah,
                    'items' => $criteria->where('bahagian', $section->section_key)->values(),
                ];
            })->values()->all();

            $participantKategori = $this->participantKategoriFor($kategori);

            $participants = Participant::query()
                ->where('event_id', $event->id)
                ->where('kategori', $participantKategori)
                ->orderBy('sort_order')
                ->orderBy('giliran')
                ->get();

            $selectedParticipant = $this->resolveSelectedParticipant($request, $participants);

            $sectionValues = $selectedParticipant !== null
                ? $this->loadSectionValues(
                    $event,
                    $storageKategori,
                    $request->user()->id,
                    $judgeSlot,
                    $sections->pluck('section_key')->all(),
                    $selectedParticipant->id
                )
                : [];

            $pesertaSetupUrl = route('events.peserta.show', [$event, $participantKategori]);

            return view('pemarkahan.'.$kategori, [
                'event' => $event,
                'kategori' => $kategori,
                'label' => $label,
                'judgeSlot' => $judgeSlot,
                'sections' => $sectionData,
                'sectionValues' => $sectionValues,
                'setupUrl' => $setupUrl,
                'participants' => $participants,
                'selectedParticipant' => $selectedParticipant,
                'pesertaSetupUrl' => $pesertaSetupUrl,
            ]);
        }

        if ($kategori === 'lagu-ketuhanan') {
            $criteria = MarkingCriterion::query()
                ->where('event_id', $event->id)
                ->where('kategori', $storageKategori)
                ->where('judge_slot', $judgeSlot)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get();

            $sections = MarkingSection::query()
                ->where('event_id', $event->id)
                ->where('kategori', $storageKategori)
                ->where('judge_slot', $judgeSlot)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get();

            $participantKategori = $this->participantKategoriFor($kategori);
            $participants = Participant::query()
                ->where('event_id', $event->id)
                ->where('kategori', $participantKategori)
                ->orderBy('sort_order')
                ->orderBy('giliran')
                ->get();

            $selectedParticipant = $this->resolveSelectedParticipant($request, $participants);

            $valueByCriterionId = collect();
            if ($selectedParticipant !== null) {
                $valueByCriterionId = MarkingCriterionValue::query()
                    ->where('user_id', $request->user()->id)
                    ->where('judge_slot', $judgeSlot)
                    ->where('participant_id', $selectedParticipant->id)
                    ->whereIn('marking_criterion_id', $criteria->pluck('id'))
                    ->get()
                    ->keyBy('marking_criterion_id');
            }

            // Kumpulkan criteria mengikut jadual (section). Jika tiada section,
            // kumpulkan dalam satu jadual 'Pemarkahan' untuk keserasian ke belakang.
            if ($sections->isNotEmpty()) {
                $tables = $sections->map(fn (MarkingSection $section): array => [
                    'section_key' => $section->section_key,
                    'label' => $section->label,
                    'items' => $criteria->where('bahagian', $section->section_key)->values(),
                ])->filter(fn (array $t) => $t['items']->isNotEmpty())->values()->all();
            } else {
                $tables = $criteria->isEmpty() ? [] : [[
                    'section_key' => 'umum',
                    'label' => 'Pemarkahan',
                    'items' => $criteria->values(),
                ]];
            }

            $pesertaSetupUrl = route('events.peserta.show', [$event, $participantKategori]);

            return view('pemarkahan.lagu-ketuhanan', [
                'event' => $event,
                'kategori' => $kategori,
                'label' => $label,
                'judgeSlot' => $judgeSlot,
                'tables' => $tables,
                'valueByCriterionId' => $valueByCriterionId,
                'setupUrl' => $setupUrl,
                'needsSetup' => $criteria->isEmpty(),
                'participants' => $participants,
                'selectedParticipant' => $selectedParticipant,
                'pesertaSetupUrl' => $pesertaSetupUrl,
            ]);
        }

        return view('pemarkahan.show', [
            'event' => $event,
            'kategori' => $kategori,
            'label' => $label,
        ]);
    }

    public function saveCriterionValues(Request $request, Event $event, string $kategori): RedirectResponse
    {
        $label = self::KATEGORI[$kategori] ?? null;
        abort_if($label === null, 404);

        $judgeSlot = $this->resolveJudgeSlot($request, $event);
        if ($judgeSlot === null) {
            return redirect()
                ->route('judge.select.show', $event)
                ->with('status', 'Sila pilih Juri dahulu sebelum menyimpan pemarkahan.');
        }

        $storageKategori = MarkingStorageKategori::key($kategori);

        // Lagu Ketuhanan mewajibkan pemilihan giliran kumpulan.
        $participantId = null;
        $selectedGiliran = null;
        if ($kategori === 'lagu-ketuhanan') {
            $participantKategori = $this->participantKategoriFor($kategori);
            $participantId = (int) $request->input('participant_id');
            $participant = $participantId > 0
                ? Participant::query()
                    ->where('id', $participantId)
                    ->where('event_id', $event->id)
                    ->where('kategori', $participantKategori)
                    ->first()
                : null;

            if ($participant === null) {
                return back()
                    ->withInput()
                    ->withErrors(['participant_id' => 'Sila pilih giliran kumpulan sebelum menyimpan pemarkahan.']);
            }

            $participantId = $participant->id;
            $selectedGiliran = $participant->giliran;
        }

        $criteriaInput = $request->input('criteria', []);
        if (! is_array($criteriaInput) || $criteriaInput === []) {
            return back()->with('success', 'Tiada pemarkahan untuk disimpan.');
        }

        $request->validate([
            'criteria' => 'required|array',
            'criteria.*.id' => 'required|integer|exists:marking_criteria,id',
            'criteria.*.catatan' => 'nullable|string',
            'criteria.*.markah' => 'nullable|integer|min:0',
        ]);

        $userId = $request->user()->id;

        $criteriaModels = MarkingCriterion::query()
            ->where('event_id', $event->id)
            ->where('kategori', $storageKategori)
            ->where('judge_slot', $judgeSlot)
            ->whereIn('id', collect($criteriaInput)->pluck('id')->map(fn ($id) => (int) $id))
            ->get()
            ->keyBy('id');

        foreach ($criteriaInput as $row) {
            $criterion = $criteriaModels->get((int) ($row['id'] ?? 0));
            if (! $criterion) {
                continue;
            }

            $rawMarkah = $row['markah'] ?? null;
            $markah = ($rawMarkah === null || $rawMarkah === '') ? null : (int) $rawMarkah;

            if ($markah !== null && $markah > $criterion->wajaran) {
                return back()->withInput()->withErrors([
                    'markah' => 'Markah untuk "'.$criterion->perkara_dihakimi.'" tidak boleh melebihi wajaran ('.$criterion->wajaran.').',
                ]);
            }

            $catatan = isset($row['catatan']) && is_string($row['catatan'])
                ? trim($row['catatan'])
                : null;

            MarkingCriterionValue::updateOrCreate(
                [
                    'marking_criterion_id' => $criterion->id,
                    'user_id' => $userId,
                    'judge_slot' => $judgeSlot,
                    'participant_id' => $participantId,
                ],
                [
                    'catatan' => $catatan !== '' ? $catatan : null,
                    'markah' => $markah,
                    'column_values' => null,
                ]
            );
        }

        if ($selectedGiliran !== null) {
            return redirect()
                ->route('pemarkahan.show', [$event, $kategori, 'giliran' => $selectedGiliran])
                ->with('success', 'Pemarkahan disimpan untuk '.strtoupper(str_replace('_', ' ', $judgeSlot)).' (Giliran '.$selectedGiliran.').');
        }

        return back()->with('success', 'Pemarkahan disimpan untuk '.strtoupper(str_replace('_', ' ', $judgeSlot)).'.');
    }

    public function saveSectionValues(Request $request, Event $event, string $kategori): RedirectResponse
    {
        $label = self::KATEGORI[$kategori] ?? null;
        abort_if($label === null, 404);

        $judgeSlot = $this->resolveJudgeSlot($request, $event);
        if ($judgeSlot === null) {
            return redirect()
                ->route('judge.select.show', $event)
                ->with('status', 'Sila pilih Juri dahulu sebelum menyimpan pemarkahan.');
        }

        $storageKategori = MarkingStorageKategori::key($kategori);

        $participantId = null;
        if (in_array($kategori, self::KATEGORI_WITH_PARTICIPANTS, true)) {
            $participantId = (int) $request->input('participant_id');
            $participant = $participantId > 0
                ? Participant::query()
                    ->where('id', $participantId)
                    ->where('event_id', $event->id)
                    ->where('kategori', $kategori)
                    ->first()
                : null;

            if ($participant === null) {
                return back()
                    ->withInput()
                    ->withErrors(['participant_id' => 'Sila pilih giliran peserta sebelum menyimpan pemarkahan.']);
            }

            $participantId = $participant->id;
        }

        $sectionModels = MarkingSection::query()
            ->where('event_id', $event->id)
            ->where('kategori', $storageKategori)
            ->where('judge_slot', $judgeSlot)
            ->get()
            ->keyBy('section_key');

        $validated = $request->validate([
            'sections' => 'required|array',
            'sections.*.catatan' => 'nullable|string',
            'sections.*.markah' => 'nullable|numeric',
        ]);

        $userId = $request->user()->id;

        foreach ($validated['sections'] as $key => $sec) {
            $section = $sectionModels->get($key);
            if (! $section) {
                continue;
            }

            $markah = $sec['markah'] ?? null;
            if ($markah !== null) {
                $markah = (float) $markah;
                if ($markah > $section->max_markah) {
                    return back()->withInput()->withErrors([
                        'markah' => 'Markah untuk "'.$section->label.'" tidak boleh melebihi '.$section->max_markah.'.',
                    ]);
                }
            }

            MarkingSectionValue::updateOrCreate(
                [
                    'event_id' => $event->id,
                    'kategori' => $storageKategori,
                    'user_id' => $userId,
                    'judge_slot' => $judgeSlot,
                    'section_key' => $key,
                    'participant_id' => $participantId,
                ],
                [
                    'catatan' => $sec['catatan'] ?? null,
                    'markah' => $markah,
                ]
            );
        }

        $redirect = back()->with('success', 'Pemarkahan disimpan untuk '.strtoupper(str_replace('_', ' ', $judgeSlot)).'.');
        if ($participantId !== null) {
            $redirect = redirect()
                ->route('pemarkahan.show', [$event, $kategori, 'giliran' => optional(Participant::find($participantId))->giliran])
                ->with('success', 'Pemarkahan disimpan untuk '.strtoupper(str_replace('_', ' ', $judgeSlot)).'.');
        }

        return $redirect;
    }

    /**
     * @param  list<string>  $sectionKeys
     * @return array<string, array{catatan: string, markah: int|null}>
     */
    private function loadSectionValues(Event $event, string $kategori, int $userId, string $judgeSlot, array $sectionKeys, ?int $participantId = null): array
    {
        $query = MarkingSectionValue::query()
            ->where('event_id', $event->id)
            ->where('kategori', $kategori)
            ->where('user_id', $userId)
            ->where('judge_slot', $judgeSlot);

        if ($participantId !== null) {
            $query->where('participant_id', $participantId);
        } else {
            $query->whereNull('participant_id');
        }

        $rows = $query->get()->keyBy('section_key');

        $out = [];
        foreach ($sectionKeys as $key) {
            $row = $rows->get($key);
            $out[$key] = [
                'catatan' => $row?->catatan ?? '',
                'markah' => $row?->markah,
            ];
        }

        return $out;
    }

    /**
     * @param  \Illuminate\Support\Collection<int, \App\Models\Participant>  $participants
     */
    private function resolveSelectedParticipant(Request $request, \Illuminate\Support\Collection $participants): ?Participant
    {
        if ($participants->isEmpty()) {
            return null;
        }

        $giliran = $request->query('giliran');
        if ($giliran === null || $giliran === '') {
            return null;
        }

        $giliran = (int) $giliran;
        if ($giliran <= 0) {
            return null;
        }

        return $participants->firstWhere('giliran', $giliran);
    }

    private function resolveJudgeSlot(Request $request, Event $event): ?string
    {
        $slot = $request->session()->get('judge_slot.'.$event->id);

        return in_array($slot, ['juri_1', 'juri_2'], true) ? $slot : null;
    }
}

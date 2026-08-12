<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\MarkingCriterion;
use App\Models\MarkingCriterionValue;
use App\Models\MarkingSection;
use App\Models\MarkingSectionValue;
use App\Models\Participant;
use App\Support\MarkingStorageKategori;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RumusanMarkahController extends Controller
{
    /**
     * @var array<string, array{label: string, participant_kategori: string, mode: string}>
     */
    private const KATEGORI = [
        'tilawah-negeri' => ['label' => 'Tilawah Negeri', 'participant_kategori' => 'tilawah-negeri', 'mode' => 'sections'],
        'tilawah-puspen' => ['label' => 'Tilawah Puspen', 'participant_kategori' => 'tilawah-puspen', 'mode' => 'sections'],
        'hafazan-negeri' => ['label' => 'Hafazan Negeri', 'participant_kategori' => 'hafazan-negeri', 'mode' => 'sections'],
        'hafazan-puspen' => ['label' => 'Hafazan Puspen', 'participant_kategori' => 'hafazan-puspen', 'mode' => 'sections'],
        'lagu-ketuhanan' => ['label' => 'Lagu Ketuhanan', 'participant_kategori' => 'kumpulan-lagu-ketuhanan', 'mode' => 'criteria'],
    ];

    private const JUDGE_SLOTS = ['juri_1', 'juri_2'];

    public function show(Request $request, Event $event): View
    {
        $userId = $request->user()->id;
        $categories = [];

        foreach (self::KATEGORI as $slug => $cfg) {
            $storageKategori = MarkingStorageKategori::key($slug);

            $participants = Participant::query()
                ->where('event_id', $event->id)
                ->where('kategori', $cfg['participant_kategori'])
                ->orderBy('sort_order')
                ->orderBy('giliran')
                ->get();

            $judges = [];
            foreach (self::JUDGE_SLOTS as $judgeSlot) {
                $judges[$judgeSlot] = $cfg['mode'] === 'sections'
                    ? $this->buildSectionsReport($event, $storageKategori, $judgeSlot, $userId, $participants)
                    : $this->buildCriteriaReport($event, $storageKategori, $judgeSlot, $userId, $participants);
            }

            $categories[] = [
                'slug' => $slug,
                'label' => $cfg['label'],
                'mode' => $cfg['mode'],
                'participant_kategori' => $cfg['participant_kategori'],
                'participants_count' => $participants->count(),
                'judges' => $judges,
            ];
        }

        return view('events.rumusan-markah', [
            'event' => $event,
            'categories' => $categories,
        ]);
    }

    /**
     * @param  \Illuminate\Support\Collection<int, \App\Models\Participant>  $participants
     * @return array{headers: list<array{key: string, label: string, max: int}>, rows: list<array<string, mixed>>, has_any_scores: bool, has_setup: bool}
     */
    private function buildSectionsReport(Event $event, string $storageKategori, string $judgeSlot, int $userId, $participants): array
    {
        $sections = MarkingSection::query()
            ->where('event_id', $event->id)
            ->where('kategori', $storageKategori)
            ->where('judge_slot', $judgeSlot)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $headers = $sections->map(fn (MarkingSection $s) => [
            'key' => $s->section_key,
            'label' => $s->label,
            'max' => (int) $s->max_markah,
        ])->values()->all();

        if ($participants->isEmpty() || $sections->isEmpty()) {
            return [
                'headers' => $headers,
                'rows' => [],
                'has_any_scores' => false,
                'has_setup' => $sections->isNotEmpty(),
            ];
        }

        $values = MarkingSectionValue::query()
            ->where('event_id', $event->id)
            ->where('kategori', $storageKategori)
            ->where('user_id', $userId)
            ->where('judge_slot', $judgeSlot)
            ->whereIn('participant_id', $participants->pluck('id'))
            ->get()
            ->groupBy('participant_id');

        $rows = [];
        $hasAnyScores = false;

        foreach ($participants as $p) {
            $pValues = ($values->get($p->id) ?? collect())->keyBy('section_key');
            $cells = [];
            $total = 0.0;
            $allFilled = true;

            foreach ($sections as $section) {
                $row = $pValues->get($section->section_key);
                $mark = $row?->markah;
                if ($mark !== null) {
                    $hasAnyScores = true;
                    $total += (float) $mark;
                } else {
                    $allFilled = false;
                }
                $cells[$section->section_key] = $mark;
            }

            $rows[] = [
                'participant' => $p,
                'cells' => $cells,
                'total' => $allFilled ? $total : null,
            ];
        }

        return [
            'headers' => $headers,
            'rows' => $rows,
            'has_any_scores' => $hasAnyScores,
            'has_setup' => true,
        ];
    }

    /**
     * @param  \Illuminate\Support\Collection<int, \App\Models\Participant>  $participants
     * @return array{headers: list<array{key: string, label: string, max: int}>, rows: list<array<string, mixed>>, has_any_scores: bool, has_setup: bool}
     */
    private function buildCriteriaReport(Event $event, string $storageKategori, string $judgeSlot, int $userId, $participants): array
    {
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

        // Headers = jadual (section) bagi lagu-ketuhanan. Jumlah wajaran = jumlah
        // wajaran criteria dalam jadual tersebut. Jika tiada section, kumpulkan
        // semua criteria dalam satu lajur "Pemarkahan".
        if ($sections->isNotEmpty()) {
            $headers = $sections->map(function (MarkingSection $s) use ($criteria) {
                $tableCriteria = $criteria->where('bahagian', $s->section_key);
                return [
                    'key' => $s->section_key,
                    'label' => $s->label,
                    'max' => (int) $tableCriteria->sum('wajaran'),
                    'criterion_ids' => $tableCriteria->pluck('id')->all(),
                ];
            })->filter(fn ($h) => $h['criterion_ids'] !== [])->values()->all();
        } else {
            $headers = $criteria->isEmpty() ? [] : [[
                'key' => 'umum',
                'label' => 'Pemarkahan',
                'max' => (int) $criteria->sum('wajaran'),
                'criterion_ids' => $criteria->pluck('id')->all(),
            ]];
        }

        if ($participants->isEmpty() || $criteria->isEmpty()) {
            return [
                'headers' => array_map(fn ($h) => ['key' => $h['key'], 'label' => $h['label'], 'max' => $h['max']], $headers),
                'rows' => [],
                'has_any_scores' => false,
                'has_setup' => $criteria->isNotEmpty(),
            ];
        }

        $values = MarkingCriterionValue::query()
            ->where('user_id', $userId)
            ->where('judge_slot', $judgeSlot)
            ->whereIn('marking_criterion_id', $criteria->pluck('id'))
            ->whereIn('participant_id', $participants->pluck('id'))
            ->get()
            ->groupBy('participant_id');

        $rows = [];
        $hasAnyScores = false;

        foreach ($participants as $p) {
            $pValues = ($values->get($p->id) ?? collect())->keyBy('marking_criterion_id');
            $cells = [];
            $total = 0.0;
            $allFilled = true;

            foreach ($headers as $h) {
                $sum = 0.0;
                $sectionAllFilled = true;
                foreach ($h['criterion_ids'] as $cid) {
                    $row = $pValues->get($cid);
                    $mark = $row?->markah;
                    if ($mark === null) {
                        $sectionAllFilled = false;
                    } else {
                        $hasAnyScores = true;
                        $sum += (float) $mark;
                    }
                }
                $cells[$h['key']] = $sectionAllFilled ? $sum : null;
                if ($sectionAllFilled) {
                    $total += $sum;
                } else {
                    $allFilled = false;
                }
            }

            $rows[] = [
                'participant' => $p,
                'cells' => $cells,
                'total' => $allFilled ? $total : null,
            ];
        }

        return [
            'headers' => array_map(fn ($h) => ['key' => $h['key'], 'label' => $h['label'], 'max' => $h['max']], $headers),
            'rows' => $rows,
            'has_any_scores' => $hasAnyScores,
            'has_setup' => true,
        ];
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\MarkingColumn;
use App\Models\MarkingCriterion;
use App\Models\MarkingSection;
use App\Models\Participant;
use App\Support\MarkingStorageKategori;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class EventSetupController extends Controller
{
    /**
     * @var array<string, string>
     */
    private const KATEGORI_LABEL = [
        'tilawah' => 'Tilawah (Negeri & Puspen)',
        'hafazan' => 'Hafazan (Negeri & Puspen)',
        'lagu-ketuhanan' => 'Lagu Ketuhanan',
    ];

    /**
     * Konfigurasi kategori pendaftaran peserta / kumpulan.
     * Medan disusun mengikut turutan paparan. Hanya medan yang disenaraikan
     * akan ditunjukkan dan disahkan.
     *
     * @var array<string, array{label: string, type: string, fields: list<string>}>
     */
    private const PESERTA_KATEGORI_CONFIG = [
        'tilawah-negeri' => [
            'label' => 'Tilawah Negeri',
            'type' => 'peserta',
            'fields' => ['giliran', 'nama', 'aadk_negeri'],
        ],
        'tilawah-puspen' => [
            'label' => 'Tilawah Puspen',
            'type' => 'peserta',
            'fields' => ['giliran', 'nama', 'aadk_negeri'],
        ],
        'hafazan-negeri' => [
            'label' => 'Hafazan Negeri',
            'type' => 'peserta',
            'fields' => ['giliran', 'nama', 'aadk_negeri', 'jantina'],
        ],
        'hafazan-puspen' => [
            'label' => 'Hafazan Puspen',
            'type' => 'peserta',
            'fields' => ['giliran', 'nama', 'aadk_negeri', 'jantina'],
        ],
        'kumpulan-lagu-ketuhanan' => [
            'label' => 'Kumpulan Lagu Ketuhanan',
            'type' => 'kumpulan',
            'fields' => ['giliran', 'nama', 'ptj'],
        ],
    ];

    public function hub(Request $request, Event $event): View
    {
        return view('events.setup-hub', [
            'event' => $event,
        ]);
    }

    public function show(Request $request, Event $event, string $judgeSlot, string $kategori): View
    {
        abort_unless(in_array($judgeSlot, ['juri_1', 'juri_2'], true), 404);
        abort_unless(MarkingStorageKategori::isValidSetupSlug($kategori), 404);

        $label = self::KATEGORI_LABEL[$kategori] ?? null;
        abort_if($label === null, 404);

        $criteria = MarkingCriterion::query()
            ->where('event_id', $event->id)
            ->where('kategori', $kategori)
            ->where('judge_slot', $judgeSlot)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        // Lagu-ketuhanan: jadual bernama (tables), setiap jadual mengandungi
        // senarai baris (perkara + wajaran). Tiada potongan markah.
        if ($kategori === 'lagu-ketuhanan') {
            $sections = MarkingSection::query()
                ->where('event_id', $event->id)
                ->where('kategori', $kategori)
                ->where('judge_slot', $judgeSlot)
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get();

            if ($sections->isNotEmpty()) {
                $tablesPayload = $sections->map(function (MarkingSection $section) use ($criteria): array {
                    $rows = $criteria
                        ->where('bahagian', $section->section_key)
                        ->map(fn (MarkingCriterion $c): array => [
                            'perkara_dihakimi' => $c->perkara_dihakimi,
                            'wajaran' => $c->wajaran,
                        ])
                        ->values()
                        ->all();

                    return [
                        'label' => $section->label,
                        'rows' => $rows === [] ? [['perkara_dihakimi' => '', 'wajaran' => 10]] : $rows,
                    ];
                })->values()->all();
            } elseif ($criteria->isNotEmpty()) {
                // Backward-compat: criteria lama tanpa bahagian atau dengan lagu/lirik
                $groups = $criteria->groupBy(fn (MarkingCriterion $c) => $c->bahagian ?: 'umum');
                $tablesPayload = $groups->map(function ($group, string $key): array {
                    $label = match ($key) {
                        'lagu' => 'Lagu',
                        'lirik' => 'Lirik',
                        'umum' => 'Jadual 1',
                        default => ucfirst(str_replace('_', ' ', $key)),
                    };
                    return [
                        'label' => $label,
                        'rows' => $group->map(fn (MarkingCriterion $c): array => [
                            'perkara_dihakimi' => $c->perkara_dihakimi,
                            'wajaran' => $c->wajaran,
                        ])->values()->all(),
                    ];
                })->values()->all();
            } else {
                $tablesPayload = [
                    ['label' => '', 'rows' => [['perkara_dihakimi' => '', 'wajaran' => 10]]],
                ];
            }

            return view('events.setup-pemarkahan', [
                'event' => $event,
                'judgeSlot' => $judgeSlot,
                'kategori' => $kategori,
                'kategoriLabel' => $label,
                'setupMode' => 'lagu',
                'tablesPayload' => $tablesPayload,
            ]);
        }

        // Tilawah/Hafazan: bahagian dinamik dengan max_markah per bahagian.
        $sections = MarkingSection::query()
            ->where('event_id', $event->id)
            ->where('kategori', $kategori)
            ->where('judge_slot', $judgeSlot)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        if ($sections->isEmpty()) {
            $sectionsPayload = [
                ['label' => '', 'max_markah' => 30, 'items' => ['']],
            ];
        } else {
            $sectionsPayload = $sections->map(function (MarkingSection $section) use ($criteria): array {
                $items = $criteria
                    ->where('bahagian', $section->section_key)
                    ->pluck('perkara_dihakimi')
                    ->values()
                    ->all();

                return [
                    'label' => $section->label,
                    'max_markah' => $section->max_markah,
                    'items' => $items === [] ? [''] : $items,
                ];
            })->values()->all();
        }

        return view('events.setup-pemarkahan', [
            'event' => $event,
            'judgeSlot' => $judgeSlot,
            'kategori' => $kategori,
            'kategoriLabel' => $label,
            'setupMode' => 'senarai',
            'sectionsPayload' => $sectionsPayload,
        ]);
    }

    public function store(Request $request, Event $event, string $judgeSlot, string $kategori): RedirectResponse
    {
        abort_unless(in_array($judgeSlot, ['juri_1', 'juri_2'], true), 404);
        abort_unless(MarkingStorageKategori::isValidSetupSlug($kategori), 404);

        $label = self::KATEGORI_LABEL[$kategori] ?? null;
        abort_if($label === null, 404);

        // ===== Lagu-ketuhanan: jadual bernama (tables) + baris perkara/wajaran =====
        if ($kategori === 'lagu-ketuhanan') {
            $validatedLagu = $request->validate([
                'tables' => 'required|array|min:1',
                'tables.*.label' => 'required|string|max:255',
                'tables.*.rows' => 'required|array|min:1',
                'tables.*.rows.*.perkara_dihakimi' => 'required|string|max:65535',
                'tables.*.rows.*.wajaran' => 'required|integer|min:1|max:1000',
            ]);

            $tablesInput = [];
            $usedKeysLagu = [];
            foreach ($validatedLagu['tables'] as $i => $table) {
                $tableLabel = trim((string) $table['label']);
                if ($tableLabel === '') {
                    continue;
                }

                $rows = [];
                foreach ($table['rows'] ?? [] as $row) {
                    $perkara = trim((string) ($row['perkara_dihakimi'] ?? ''));
                    if ($perkara === '') {
                        continue;
                    }
                    $rows[] = [
                        'perkara_dihakimi' => $perkara,
                        'wajaran' => (int) $row['wajaran'],
                    ];
                }

                if ($rows === []) {
                    continue;
                }

                $base = Str::slug($tableLabel, '_');
                $key = $base !== '' ? $base : 'jadual_'.($i + 1);
                $suffix = 2;
                while (in_array($key, $usedKeysLagu, true)) {
                    $key = ($base !== '' ? $base : 'jadual').'_'.$suffix;
                    $suffix++;
                }
                $usedKeysLagu[] = $key;

                $tablesInput[] = [
                    'section_key' => $key,
                    'label' => $tableLabel,
                    'rows' => $rows,
                ];
            }

            if ($tablesInput === []) {
                return back()
                    ->withErrors(['tables' => 'Sekurang-kurangnya satu jadual dengan satu baris diperlukan.'])
                    ->withInput();
            }

            DB::transaction(function () use ($tablesInput, $event, $kategori, $judgeSlot): void {
                MarkingCriterion::query()
                    ->where('event_id', $event->id)
                    ->where('kategori', $kategori)
                    ->where('judge_slot', $judgeSlot)
                    ->delete();

                MarkingSection::query()
                    ->where('event_id', $event->id)
                    ->where('kategori', $kategori)
                    ->where('judge_slot', $judgeSlot)
                    ->delete();

                MarkingColumn::query()
                    ->where('event_id', $event->id)
                    ->where('kategori', $kategori)
                    ->where('judge_slot', $judgeSlot)
                    ->delete();

                foreach ($tablesInput as $si => $table) {
                    $sumWajaran = array_sum(array_column($table['rows'], 'wajaran'));

                    MarkingSection::create([
                        'event_id' => $event->id,
                        'kategori' => $kategori,
                        'judge_slot' => $judgeSlot,
                        'section_key' => $table['section_key'],
                        'label' => $table['label'],
                        'max_markah' => max(1, (int) $sumWajaran),
                        'sort_order' => $si,
                    ]);

                    foreach ($table['rows'] as $ri => $row) {
                        MarkingCriterion::create([
                            'event_id' => $event->id,
                            'kategori' => $kategori,
                            'judge_slot' => $judgeSlot,
                            'bahagian' => $table['section_key'],
                            'perkara_dihakimi' => $row['perkara_dihakimi'],
                            'wajaran' => $row['wajaran'],
                            'sort_order' => $ri,
                        ]);
                    }
                }
            });

            return redirect()
                ->route('events.setup.hub', $event)
                ->with('status', 'Tetapan '.$label.' ('.strtoupper(str_replace('_', ' ', $judgeSlot)).') disimpan.');
        }

        // ===== Tilawah/Hafazan: bahagian dinamik =====
        $validated = $request->validate([
            'sections' => 'required|array|min:1',
            'sections.*.label' => 'required|string|max:255',
            'sections.*.max_markah' => 'required|integer|min:1|max:200',
            'sections.*.items' => 'nullable|array',
            'sections.*.items.*' => 'nullable|string|max:65535',
        ]);

        $sectionsInput = [];
        $usedKeys = [];
        foreach ($validated['sections'] as $i => $section) {
            $label_ = trim((string) $section['label']);
            if ($label_ === '') {
                continue;
            }

            $items = array_values(array_filter(
                array_map(
                    static fn ($t) => is_string($t) ? trim($t) : '',
                    $section['items'] ?? []
                ),
                static fn ($t) => $t !== ''
            ));

            if ($items === []) {
                continue;
            }

            $base = Str::slug($label_, '_');
            $key = $base !== '' ? $base : 'bahagian_'.($i + 1);
            $suffix = 2;
            while (in_array($key, $usedKeys, true)) {
                $key = ($base !== '' ? $base : 'bahagian').'_'.$suffix;
                $suffix++;
            }
            $usedKeys[] = $key;

            $sectionsInput[] = [
                'section_key' => $key,
                'label' => $label_,
                'max_markah' => (int) $section['max_markah'],
                'items' => $items,
            ];
        }

        if ($sectionsInput === []) {
            return back()
                ->withErrors(['sections' => 'Sekurang-kurangnya satu bahagian dengan satu perkara.'])
                ->withInput();
        }

        DB::transaction(function () use ($sectionsInput, $event, $kategori, $judgeSlot): void {
            MarkingCriterion::query()
                ->where('event_id', $event->id)
                ->where('kategori', $kategori)
                ->where('judge_slot', $judgeSlot)
                ->delete();

            MarkingSection::query()
                ->where('event_id', $event->id)
                ->where('kategori', $kategori)
                ->where('judge_slot', $judgeSlot)
                ->delete();

            // Buang juga rekod kolum lama (jika ada dari data lagu-ketuhanan lama).
            MarkingColumn::query()
                ->where('event_id', $event->id)
                ->where('kategori', $kategori)
                ->where('judge_slot', $judgeSlot)
                ->delete();

            foreach ($sectionsInput as $si => $section) {
                MarkingSection::create([
                    'event_id' => $event->id,
                    'kategori' => $kategori,
                    'judge_slot' => $judgeSlot,
                    'section_key' => $section['section_key'],
                    'label' => $section['label'],
                    'max_markah' => $section['max_markah'],
                    'sort_order' => $si,
                ]);

                foreach ($section['items'] as $ii => $text) {
                    MarkingCriterion::create([
                        'event_id' => $event->id,
                        'kategori' => $kategori,
                        'judge_slot' => $judgeSlot,
                        'bahagian' => $section['section_key'],
                        'perkara_dihakimi' => $text,
                        'wajaran' => 0,
                        'sort_order' => $ii,
                    ]);
                }
            }
        });

        return redirect()
            ->route('events.setup.hub', $event)
            ->with('status', 'Tetapan '.$label.' ('.strtoupper(str_replace('_', ' ', $judgeSlot)).') disimpan.');
    }

    public function showParticipants(Request $request, Event $event, string $kategori): View
    {
        $config = self::PESERTA_KATEGORI_CONFIG[$kategori] ?? null;
        abort_if($config === null, 404);

        $participants = Participant::query()
            ->where('event_id', $event->id)
            ->where('kategori', $kategori)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $blankRow = $this->blankRowForFields($config['fields']);

        $participantsPayload = $participants->isEmpty()
            ? [$blankRow]
            : $participants->map(function (Participant $p) use ($config): array {
                $row = [];
                foreach ($config['fields'] as $field) {
                    $row[$field] = match ($field) {
                        'giliran' => (int) ($p->giliran ?? 0),
                        default => (string) ($p->{$field} ?? ''),
                    };
                }
                return $row;
            })->values()->all();

        return view('events.peserta', [
            'event' => $event,
            'kategori' => $kategori,
            'kategoriLabel' => $config['label'],
            'kategoriType' => $config['type'],
            'fields' => $config['fields'],
            'fieldMeta' => $this->fieldMeta($config['type']),
            'participantsPayload' => $participantsPayload,
        ]);
    }

    public function storeParticipants(Request $request, Event $event, string $kategori): RedirectResponse
    {
        $config = self::PESERTA_KATEGORI_CONFIG[$kategori] ?? null;
        abort_if($config === null, 404);

        $rules = ['participants' => 'required|array|min:1'];
        foreach ($config['fields'] as $field) {
            $rules['participants.*.'.$field] = match ($field) {
                'giliran' => 'required|integer|min:1|max:9999',
                'jantina' => 'nullable|in:L,P',
                default => 'required|string|max:255',
            };
        }

        $validated = $request->validate($rules);

        $rows = [];
        $seenGiliran = [];
        foreach ($validated['participants'] as $row) {
            $giliran = (int) ($row['giliran'] ?? 0);
            if ($giliran <= 0 || in_array($giliran, $seenGiliran, true)) {
                continue;
            }
            $seenGiliran[] = $giliran;

            $record = ['giliran' => $giliran];
            foreach ($config['fields'] as $field) {
                if ($field === 'giliran') {
                    continue;
                }
                $value = $row[$field] ?? null;
                if ($field === 'jantina') {
                    $record[$field] = in_array($value, ['L', 'P'], true) ? $value : null;
                } else {
                    $record[$field] = is_string($value) && trim($value) !== '' ? trim($value) : null;
                }
            }
            $rows[] = $record;
        }

        if ($rows === []) {
            return back()
                ->withErrors(['participants' => 'Sekurang-kurangnya satu rekod dengan giliran unik diperlukan.'])
                ->withInput();
        }

        DB::transaction(function () use ($rows, $event, $kategori): void {
            Participant::query()
                ->where('event_id', $event->id)
                ->where('kategori', $kategori)
                ->delete();

            foreach ($rows as $i => $row) {
                Participant::create(array_merge([
                    'event_id' => $event->id,
                    'kategori' => $kategori,
                    'sort_order' => $i,
                ], $row));
            }
        });

        return redirect()
            ->route('events.setup.hub', $event)
            ->with('status', 'Pendaftaran '.$config['label'].' disimpan.');
    }

    /**
     * @param  list<string>  $fields
     * @return array<string, int|string>
     */
    private function blankRowForFields(array $fields): array
    {
        $row = [];
        foreach ($fields as $field) {
            $row[$field] = match ($field) {
                'giliran' => 1,
                default => '',
            };
        }
        return $row;
    }

    /**
     * Label & atribut setiap medan mengikut jenis (peserta/kumpulan).
     *
     * @return array<string, array{label: string, type: string, placeholder?: string}>
     */
    private function fieldMeta(string $type): array
    {
        $isKumpulan = $type === 'kumpulan';

        return [
            'giliran' => [
                'label' => $isKumpulan ? 'Giliran Kumpulan' : 'Giliran Peserta',
                'type' => 'number',
                'placeholder' => 'Contoh: 1, 2, 3...',
            ],
            'nama' => [
                'label' => $isKumpulan ? 'Nama Kumpulan' : 'Nama Peserta',
                'type' => 'text',
                'placeholder' => $isKumpulan ? 'Nama kumpulan...' : 'Nama penuh peserta...',
            ],
            'aadk_negeri' => [
                'label' => 'AADK Negeri',
                'type' => 'text',
                'placeholder' => 'Negeri AADK...',
            ],
            'jantina' => [
                'label' => 'Jantina',
                'type' => 'jantina',
            ],
            'ptj' => [
                'label' => 'PTJ',
                'type' => 'text',
                'placeholder' => 'Pusat Tanggungjawab...',
            ],
        ];
    }
}

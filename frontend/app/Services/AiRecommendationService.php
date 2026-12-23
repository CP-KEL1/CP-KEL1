<?php

namespace App\Services;

use App\Models\Menu;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AiRecommendationService
{
    /**
     * Rekomendasi menu pendamping berdasarkan pola pembelian bersama (F14)
     * dengan fallback ke menu populer & kategori pelengkap jika data historis belum mencukupi (NF09).
     */
    public static function getCompanionRecommendations(array $cartMenuIds, int $limit = 6): array
    {
        $cartIds = collect($cartMenuIds)->map(fn ($id) => (int) $id)->filter()->values();

        $availableMenus = Menu::with('category')
            ->where('availability_status', 'Tersedia')
            ->where('stock', '>', 0)
            ->whereHas('category', function ($q) {
                $q->where('status', 'Aktif');
            })
            ->whereNotIn('id', $cartIds->all())
            ->get();

        if ($availableMenus->isEmpty()) {
            return [
                'menus' => collect(),
                'source' => 'empty',
                'note' => 'Belum ada menu tambahan lain yang tersedia saat ini.',
            ];
        }

        $coOccurrenceScores = [];
        $source = 'popular';

        if ($cartIds->isNotEmpty()) {
            $relatedOrderIds = DB::table('order_items')
                ->whereIn('menu_id', $cartIds->all())
                ->distinct()
                ->pluck('order_id');

            if ($relatedOrderIds->isNotEmpty()) {
                $coOccurrenceScores = DB::table('order_items')
                    ->whereIn('order_id', $relatedOrderIds->all())
                    ->whereNotIn('menu_id', $cartIds->all())
                    ->select('menu_id', DB::raw('SUM(quantity) as freq'))
                    ->groupBy('menu_id')
                    ->pluck('freq', 'menu_id')
                    ->toArray();

                if (!empty($coOccurrenceScores)) {
                    $source = 'co_occurrence';
                }
            }
        }

        $salesCounts = DB::table('order_items')
            ->select('menu_id', DB::raw('SUM(quantity) as total_sold'))
            ->groupBy('menu_id')
            ->pluck('total_sold', 'menu_id')
            ->toArray();

        $cartCategories = $cartIds->isNotEmpty()
            ? Menu::with('category')->whereIn('id', $cartIds->all())->get()
                ->map(fn ($m) => strtolower($m->category?->name ?? ''))
                ->filter()
                ->unique()
            : collect();

        $ranked = $availableMenus->sortByDesc(function (Menu $menu) use ($coOccurrenceScores, $salesCounts, $cartCategories) {
            $coScore = (int) ($coOccurrenceScores[$menu->id] ?? 0) * 100;
            $popScore = (int) ($salesCounts[$menu->id] ?? 0);
            $catName = strtolower($menu->category?->name ?? '');

            // Prioritaskan minuman/cemilan sebagai pelengkap bila keranjang belum memilikinya
            $complementBonus = 0;
            if ($cartCategories->isNotEmpty() && !$cartCategories->contains($catName)) {
                if (str_contains($catName, 'minum') || str_contains($catName, 'cemilan')) {
                    $complementBonus = 25;
                } else {
                    $complementBonus = 10;
                }
            }

            return $coScore + $popScore + $complementBonus;
        })->take($limit)->values();

        $note = $source === 'co_occurrence'
            ? 'Rekomendasi AI berdasarkan kombinasi menu yang sering dipesan bersamaan.'
            : 'Data kombinasi pesanan historis masih terbatas; menampilkan menu pendamping terpopuler.';

        self::recordAiAnalysis(
            dataType: 'order_items_cooccurrence',
            sourceDescription: 'Keranjang menu IDs: [' . $cartIds->implode(',') . ']',
            resultType: 'smart_menu_recommendation',
            resultData: [
                'source' => $source,
                'recommended_menu_ids' => $ranked->pluck('id')->all(),
            ]
        );

        return [
            'menus' => $ranked,
            'source' => $source,
            'note' => $note,
        ];
    }

    /**
     * Rekomendasi interaktif untuk halaman Karo Asisten (Gambar 5.6, F14, NF09).
     */
    public static function recommendByPrompt(?string $prompt, array $cartMenuIds = [], int $limit = 6): array
    {
        $cleanPrompt = trim((string) ($prompt ?? ''));
        $lowerPrompt = mb_strtolower($cleanPrompt);

        $availableMenus = Menu::with('category')
            ->where('availability_status', 'Tersedia')
            ->where('stock', '>', 0)
            ->whereHas('category', function ($q) {
                $q->where('status', 'Aktif');
            })
            ->get();

        if ($availableMenus->isEmpty()) {
            return [
                'reply' => 'Maaf, belum ada menu yang tersedia untuk direkomendasikan saat ini.',
                'featured' => collect(),
                'others' => collect(),
                'data_sufficient' => false,
                'disclaimer' => 'Belum ada data menu aktif di sistem.',
            ];
        }

        // Deteksi batas budget dari prompt (mis. 20rb, 20k, 20.000, 20000, murah, hemat)
        $maxBudget = null;
        if (preg_match('/(\d+(?:[.,]\d+)?)\s*(rb|ribu|k)\b/iu', $lowerPrompt, $m)) {
            $maxBudget = (float) str_replace(',', '.', $m[1]) * 1000;
        } elseif (preg_match('/\b(\d{1,3}(?:\.\d{3})+)\b/', $lowerPrompt, $m)) {
            $maxBudget = (float) str_replace('.', '', $m[1]);
        } elseif (preg_match('/\b(\d{4,6})\b/', $lowerPrompt, $m)) {
            $maxBudget = (float) $m[1];
        } elseif (self::matchesAnyWord($lowerPrompt, ['murah', 'hemat', 'terjangkau'])) {
            $maxBudget = 20000;
        }

        $cartIds = collect($cartMenuIds)->map(fn ($id) => (int) $id)->filter()->values();
        $coOccurrenceScores = [];

        if ($cartIds->isNotEmpty()) {
            $relatedOrderIds = DB::table('order_items')
                ->whereIn('menu_id', $cartIds->all())
                ->distinct()
                ->pluck('order_id');

            if ($relatedOrderIds->isNotEmpty()) {
                $coOccurrenceScores = DB::table('order_items')
                    ->whereIn('order_id', $relatedOrderIds->all())
                    ->whereNotIn('menu_id', $cartIds->all())
                    ->select('menu_id', DB::raw('SUM(quantity) as freq'))
                    ->groupBy('menu_id')
                    ->pluck('freq', 'menu_id')
                    ->toArray();
            }
        }

        $salesCounts = DB::table('order_items')
            ->select('menu_id', DB::raw('SUM(quantity) as total_sold'))
            ->groupBy('menu_id')
            ->pluck('total_sold', 'menu_id')
            ->toArray();

        $totalHistoricalOrders = DB::table('orders')->count();
        $dataSufficient = $totalHistoricalOrders >= 3 || !empty($coOccurrenceScores);

        // Deteksi intent kategori menggunakan word boundary agar "es" tidak cocok ke "spesial"/"tersedia"
        $foodIntentWords = [
            'makanan', 'makan', 'lapar', 'kenyang', 'lauk',
            'nasi', 'ayam', 'ikan', 'daging', 'babi', 'sapi', 'bebek',
            'mie', 'mi', 'bihun', 'kwetiau', 'soto', 'sup', 'sop',
            'bakso', 'gulai', 'rendang', 'sate', 'pecel', 'lalapan',
            'penyet', 'geprek', 'goreng', 'bakar', 'panggang', 'kuah',
            'berkuah', 'rebus', 'tumis', 'gomak',
        ];
        $drinkIntentWords = [
            'minuman', 'minum', 'haus', 'segar', 'dingin', 'es', 'ice',
            'teh', 'kopi', 'jus', 'juice', 'susu', 'latte', 'cappuccino',
            'matcha', 'coklat', 'sirup', 'boba', 'squash', 'mineral',
        ];
        $snackIntentWords = [
            'cemilan', 'camilan', 'snack', 'ngemil', 'ringan',
            'kentang', 'pisang', 'roti', 'dimsum', 'cireng',
            'mendoan', 'dessert', 'kue', 'gorengan',
        ];

        $tasteGroups = [
            'pedas' => ['pedas', 'sambal', 'rica', 'cabai', 'cabe', 'andaliman', 'hot', 'geprek', 'balado', 'mercon'],
            'kuah' => ['kuah', 'berkuah', 'soto', 'sup', 'sop', 'gulai', 'gomak', 'bakso', 'rawon'],
            'goreng' => ['goreng', 'panggang', 'bakar', 'crispy', 'renyah', 'geprek'],
            'dingin' => ['dingin', 'es', 'ice', 'segar', 'jus', 'juice', 'squash', 'boba'],
            'panas' => ['panas', 'hangat', 'hot', 'kuah', 'berkuah', 'soto', 'sup', 'sop'],
        ];

        $wantsFood = self::matchesAnyWord($lowerPrompt, $foodIntentWords);
        $wantsDrink = self::matchesAnyWord($lowerPrompt, $drinkIntentWords);
        $wantsSnack = self::matchesAnyWord($lowerPrompt, $snackIntentWords);
        $wantsCompanion = self::matchesAnyWord($lowerPrompt, ['pendamping', 'keranjang', 'teman', 'pasangan', 'cocok']);

        // Deteksi kecocokan langsung nama kategori aktif di database
        $matchedCategoryNames = [];
        $activeCategoryNames = $availableMenus
            ->map(fn (Menu $m) => mb_strtolower(trim((string) ($m->category?->name ?? ''))))
            ->filter()
            ->unique()
            ->values();

        foreach ($activeCategoryNames as $catName) {
            if (self::matchesAnyWord($lowerPrompt, [$catName])) {
                $matchedCategoryNames[] = $catName;
            }
        }

        // Deteksi grup rasa/penyajian yang diminta
        $activeTasteGroups = [];
        foreach ($tasteGroups as $group => $words) {
            if (self::matchesAnyWord($lowerPrompt, $words)) {
                $activeTasteGroups[$group] = $words;
            }
        }

        // Khusus kata "goreng" di dalam nama menu seperti "nasi goreng" / "kentang goreng"
        $candidates = $availableMenus;
        $appliedFilterLabel = null;

        // 1. FILTER KATEGORI KETAT
        if ($cleanPrompt !== '') {
            if ($wantsFood && !$wantsDrink) {
                $candidates = $candidates->filter(fn (Menu $m) => self::isFoodMenu($m))->values();
                $appliedFilterLabel = 'makanan';
            } elseif ($wantsDrink && !$wantsFood && !$wantsSnack) {
                $candidates = $candidates->filter(fn (Menu $m) => self::isDrinkMenu($m))->values();
                $appliedFilterLabel = 'minuman';
            } elseif ($wantsSnack && !$wantsFood && !$wantsDrink) {
                $candidates = $candidates->filter(fn (Menu $m) => self::isSnackMenu($m))->values();
                $appliedFilterLabel = 'cemilan';
            } elseif (!empty($matchedCategoryNames)) {
                $candidates = $candidates
                    ->filter(fn (Menu $m) => in_array(mb_strtolower(trim((string) ($m->category?->name ?? ''))), $matchedCategoryNames, true))
                    ->values();
                $appliedFilterLabel = implode(' / ', $matchedCategoryNames);
            }
        }

        // 2. FILTER BUDGET KETAT
        if ($maxBudget !== null) {
            $candidates = $candidates
                ->filter(fn (Menu $m) => (float) $m->price <= $maxBudget)
                ->values();
        }

        // 3. FILTER KATA KUNCI HIDANGAN / RASA KETAT
        $stopwords = [
            'yang', 'yg', 'dan', 'atau', 'apa', 'saja', 'aja', 'ada', 'tersedia', 'ready',
            'kosong', 'habis', 'menu', 'makan', 'makanan', 'minum', 'minuman',
            'cemilan', 'camilan', 'snack', 'ngemil', 'ringan', 'lapar', 'haus', 'kenyang',
            'rekomendasi', 'rekomendasikan', 'saran', 'sarankan', 'pilihan', 'pilih',
            'spesial', 'favorit', 'enak', 'lezat', 'mantap', 'terbaik', 'terlaris', 'populer',
            'hemat', 'murah', 'terjangkau', 'harga', 'budget', 'dibawah', 'bawah',
            'maksimal', 'max', 'minimal', 'diatas', 'kurang', 'dari', 'atas', 'sekitar',
            'kisaran', 'sampai', 'hingga', 'lebih', 'di', 'ke', 'pada', 'oleh',
            'dengan', 'tanpa', 'sama', 'untuk', 'buat', 'bisa', 'boleh', 'punya',
            'pendamping', 'keranjang', 'teman', 'pasangan', 'cocok', 'tambah',
            'dong', 'deh', 'ya', 'yah', 'nih', 'sih', 'tuh', 'kok', 'lah', 'pun', 'kan',
            'kak', 'min', 'bang', 'bro', 'sis', 'pak', 'bu', 'om', 'yuk', 'tolong',
            'cari', 'carikan', 'tampil', 'tampilkan', 'lihat', 'mau', 'pengen', 'ingin',
            'saya', 'aku', 'kita', 'kami', 'kamu', 'paling', 'banget', 'sekali', 'juga',
            'kasih', 'minta', 'list', 'daftar', 'semua', 'lain', 'lainnya', 'lagi',
            'ini', 'itu', 'sini', 'situ', 'sana', 'sekarang', 'hari', 'dulu', 'baru',
            'masih', 'sudah', 'udah', 'belum', 'blm', 'kalo', 'kalau', 'pas', 'cuma',
            'hanya', 'tapi', 'karena', 'soalnya', 'seperti', 'kayak', 'contoh',
            'segar', 'dingin', 'panas', 'hangat', 'tidak', 'gak', 'ga', 'gk', 'ngga', 'nggak', 'tak',
        ];

        $rawTokens = collect(preg_split('/[\s,.;:!?()\/]+/u', $lowerPrompt))
            ->filter(fn ($t) => is_string($t) && mb_strlen($t) >= 2)
            ->values();

        $specificTokens = $rawTokens->filter(function (string $tok) use ($stopwords, $matchedCategoryNames) {
            if (in_array($tok, $stopwords, true)) {
                return false;
            }
            // Abaikan token angka / budget seperti 20rb, 20k, 15000, rp
            if ($tok === 'rp' || preg_match('/^\d+(?:[.,]\d+)?(rb|ribu|k)?$/iu', $tok)) {
                return false;
            }
            // Abaikan kata kategori persis yang sudah difilter pada tahap 1
            if (in_array($tok, $matchedCategoryNames, true)) {
                return false;
            }
            return mb_strlen($tok) >= 2;
        })->values();

        // Filter rasa hanya untuk grup spesifik (jangan memfilter ulang "dingin"/"segar" jika kategori sudah minuman)
        $strictTasteGroups = $activeTasteGroups;
        if ($wantsDrink && !$wantsFood) {
            unset($strictTasteGroups['dingin']);
        }

        if ($cleanPrompt !== '' && !$wantsCompanion && ($specificTokens->isNotEmpty() || !empty($strictTasteGroups))) {
            // Tahap A: prioritaskan menu yang cocok SEMUA kata kunci hidangan (mis. "nasi goreng" -> hanya Nasi Goreng)
            if ($specificTokens->count() >= 2) {
                $allMatched = $candidates->filter(function (Menu $menu) use ($specificTokens) {
                    $haystack = self::menuHaystack($menu);
                    foreach ($specificTokens as $tok) {
                        if (!self::matchesAnyWord($haystack, [$tok])) {
                            return false;
                        }
                    }
                    return true;
                })->values();

                if ($allMatched->isNotEmpty()) {
                    $candidates = $allMatched;
                } else {
                    $candidates = $candidates->filter(function (Menu $menu) use ($specificTokens, $strictTasteGroups) {
                        $haystack = self::menuHaystack($menu);
                        foreach ($specificTokens as $tok) {
                            if (self::matchesAnyWord($haystack, [$tok])) {
                                return true;
                            }
                        }
                        foreach ($strictTasteGroups as $words) {
                            if (self::matchesAnyWord($haystack, $words)) {
                                return true;
                            }
                        }
                        return false;
                    })->values();
                }
            } else {
                $candidates = $candidates->filter(function (Menu $menu) use ($specificTokens, $strictTasteGroups) {
                    $haystack = self::menuHaystack($menu);
                    foreach ($specificTokens as $tok) {
                        if (self::matchesAnyWord($haystack, [$tok])) {
                            return true;
                        }
                    }
                    foreach ($strictTasteGroups as $words) {
                        if (self::matchesAnyWord($haystack, $words)) {
                            return true;
                        }
                    }
                    return false;
                })->values();
            }
        }

        // 4. Filter pendamping keranjang
        if ($wantsCompanion && $cartIds->isNotEmpty()) {
            $nonCart = $candidates->filter(fn (Menu $m) => !$cartIds->contains($m->id))->values();
            if ($nonCart->isNotEmpty()) {
                $candidates = $nonCart;
            }
        }

        // 5. Hasil kosong yang jujur (jangan menampilkan minuman saat tanya makanan atau menu yang tidak ada)
        if ($candidates->isEmpty()) {
            if ($maxBudget !== null && $appliedFilterLabel !== null) {
                $reply = 'Maaf, saat ini belum ada menu ' . $appliedFilterLabel . ' yang tersedia di bawah Rp ' . number_format($maxBudget, 0, ',', '.') . '.';
            } elseif ($maxBudget !== null) {
                $reply = 'Maaf, saat ini belum ada menu yang tersedia dengan budget maksimal Rp ' . number_format($maxBudget, 0, ',', '.') . '.';
            } elseif ($appliedFilterLabel !== null) {
                $reply = 'Maaf, saat ini belum ada menu ' . $appliedFilterLabel . ' yang cocok dengan "' . $cleanPrompt . '".';
            } else {
                $reply = 'Maaf, saat ini belum ada menu yang cocok dengan "' . $cleanPrompt . '".';
            }

            $disclaimer = 'Coba tanyakan dengan kata kunci lain atau lihat daftar menu lengkap kami.';

            self::recordAiAnalysis(
                dataType: 'customer_prompt_recommendation',
                sourceDescription: $cleanPrompt,
                resultType: 'smart_menu_recommendation',
                resultData: [
                    'prompt' => $cleanPrompt,
                    'featured_ids' => [],
                    'other_ids' => [],
                    'data_sufficient' => $dataSufficient,
                ]
            );

            return [
                'reply' => $reply,
                'featured' => collect(),
                'others' => collect(),
                'data_sufficient' => $dataSufficient,
                'disclaimer' => $disclaimer,
            ];
        }

        // 6. Peringkat relevansi & popularitas di dalam kandidat yang sudah terfilter akurat
        $scored = $candidates->map(function (Menu $menu) use (
            $specificTokens,
            $strictTasteGroups,
            $coOccurrenceScores,
            $salesCounts,
            $lowerPrompt
        ) {
            $score = 0;
            $nameLower = mb_strtolower($menu->name);
            $haystack = self::menuHaystack($menu);

            if ($lowerPrompt !== '' && str_contains($lowerPrompt, $nameLower)) {
                $score += 120;
            }

            foreach ($specificTokens as $tok) {
                if (self::matchesAnyWord($nameLower, [$tok])) {
                    $score += 65;
                } elseif (self::matchesAnyWord($haystack, [$tok])) {
                    $score += 35;
                }
            }

            foreach ($strictTasteGroups as $words) {
                if (self::matchesAnyWord($haystack, $words)) {
                    $score += 40;
                }
            }

            $score += (int) ($coOccurrenceScores[$menu->id] ?? 0) * 35;
            $score += min(50, (int) ($salesCounts[$menu->id] ?? 0) * 5);

            return ['menu' => $menu, 'score' => $score];
        })->sortByDesc('score')->pluck('menu')->take($limit)->values();

        $featured = $scored->take(2)->values();
        $others = $scored->slice(2)->values();

        if ($cleanPrompt === '') {
            $reply = 'Berikut pilihan menu favorit dan rekomendasi terbaik dari Kedai Karo untukmu:';
        } elseif ($maxBudget !== null && $appliedFilterLabel !== null) {
            $reply = 'Ini rekomendasi menu ' . $appliedFilterLabel . ' dengan harga maksimal Rp ' . number_format($maxBudget, 0, ',', '.') . ':';
        } elseif ($maxBudget !== null) {
            $reply = 'Ini rekomendasi menu yang sesuai dengan budget maksimal Rp ' . number_format($maxBudget, 0, ',', '.') . ':';
        } elseif ($appliedFilterLabel !== null && $specificTokens->isEmpty() && empty($strictTasteGroups)) {
            $reply = 'Berikut pilihan menu ' . $appliedFilterLabel . ' yang tersedia saat ini:';
        } elseif ($appliedFilterLabel !== null) {
            $reply = 'Ini rekomendasi menu ' . $appliedFilterLabel . ' yang paling cocok dengan permintaanmu:';
        } else {
            $reply = 'Ini rekomendasi menu dari Karo Asisten yang paling cocok dengan permintaanmu:';
        }

        $disclaimer = $dataSufficient
            ? 'Rekomendasi disusun berdasarkan pola pesanan pelanggan dan ketersediaan menu saat ini.'
            : 'Data riwayat pesanan masih terbatas; rekomendasi menampilkan menu tersedia dan pilihan terpopuler saat ini.';

        self::recordAiAnalysis(
            dataType: 'customer_prompt_recommendation',
            sourceDescription: $cleanPrompt !== '' ? $cleanPrompt : 'Initial Karo Asisten recommendations',
            resultType: 'smart_menu_recommendation',
            resultData: [
                'prompt' => $cleanPrompt,
                'featured_ids' => $featured->pluck('id')->all(),
                'other_ids' => $others->pluck('id')->all(),
                'data_sufficient' => $dataSufficient,
            ]
        );

        return [
            'reply' => $reply,
            'featured' => $featured,
            'others' => $others,
            'data_sufficient' => $dataSufficient,
            'disclaimer' => $disclaimer,
        ];
    }

    private static function matchesAnyWord(string $text, array $words): bool
    {
        if ($text === '' || empty($words)) {
            return false;
        }

        $escaped = array_map(fn (string $w) => preg_quote(mb_strtolower(trim($w)), '/'), $words);
        $escaped = array_filter($escaped, fn (string $w) => $w !== '');

        if (empty($escaped)) {
            return false;
        }

        $pattern = '/(?<![\p{L}\p{N}])(?:' . implode('|', $escaped) . ')(?![\p{L}\p{N}])/iu';

        return preg_match($pattern, $text) === 1;
    }

    private static function menuHaystack(Menu $menu): string
    {
        $variants = method_exists($menu, 'normalizedVariants')
            ? implode(' ', $menu->normalizedVariants())
            : '';

        return mb_strtolower(trim(implode(' ', [
            $menu->name ?? '',
            $menu->description ?? '',
            $menu->category?->name ?? '',
            $variants,
        ])));
    }

    private static function isDrinkMenu(Menu $menu): bool
    {
        $catName = mb_strtolower($menu->category?->name ?? '');
        if (
            str_contains($catName, 'minum')
            || str_contains($catName, 'kopi')
            || str_contains($catName, 'teh')
            || str_contains($catName, 'jus')
            || str_contains($catName, 'juice')
            || str_contains($catName, 'drink')
            || str_contains($catName, 'beverage')
        ) {
            return true;
        }

        if (str_contains($catName, 'makan') || str_contains($catName, 'cemil') || str_contains($catName, 'camil') || str_contains($catName, 'snack')) {
            return false;
        }

        $nameLower = mb_strtolower($menu->name ?? '');

        return self::matchesAnyWord($nameLower, [
            'es', 'teh', 'kopi', 'jus', 'juice', 'susu', 'latte', 'matcha',
            'sirup', 'boba', 'squash', 'mineral', 'lemon', 'jeruk', 'alpukat', 'mangga',
        ]);
    }

    private static function isSnackMenu(Menu $menu): bool
    {
        $catName = mb_strtolower($menu->category?->name ?? '');
        if (
            str_contains($catName, 'cemil')
            || str_contains($catName, 'camil')
            || str_contains($catName, 'snack')
            || str_contains($catName, 'ringan')
            || str_contains($catName, 'dessert')
            || str_contains($catName, 'kue')
            || str_contains($catName, 'gorengan')
        ) {
            return true;
        }

        $nameLower = mb_strtolower($menu->name ?? '');

        return self::matchesAnyWord($nameLower, [
            'kentang', 'pisang', 'roti', 'dimsum', 'cireng', 'mendoan', 'kerupuk',
        ]);
    }

    private static function isFoodMenu(Menu $menu): bool
    {
        return !self::isDrinkMenu($menu);
    }

    private static function recordAiAnalysis(
        string $dataType,
        string $sourceDescription,
        string $resultType,
        array $resultData
    ): void {
        if (!Schema::hasTable('ai_data') || !Schema::hasTable('ai_results')) {
            return;
        }

        try {
            $now = now();
            DB::table('ai_data')->insert([
                'data_type' => $dataType,
                'source_description' => mb_substr($sourceDescription, 0, 500),
                'recorded_at' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ]);

            DB::table('ai_results')->insert([
                'result_type' => $resultType,
                'result_data' => json_encode($resultData),
                'generated_at' => $now,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        } catch (\Throwable) {
            // Jangan menghambat alur pemesanan pelanggan jika pencatatan log AI gagal
        }
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Organization;
use App\Models\Tag;

class AdminSummaryController extends Controller
{
    public function index()
    {
        // Agregat langsung di database: count, min, max
        $totalEvents = Event::count();
        $earliestDate = Event::min('event_date');
        $latestDate = Event::max('event_date');

        // groupBy: jumlah event per kategori (key = kode kategori)
        $byCategory = Event::selectRaw('category, COUNT(*) as total')
            ->groupBy('category')
            ->pluck('total', 'category');

        // Status tidak disimpan di DB, jadi dihitung lewat statusPendaftaran()
        $statusCounts = [
            'open' => 0,
            'closing' => 0,
            'closed' => 0,
        ];

        foreach (Event::all(['registration_deadline']) as $event) {
            $statusCounts[$event->statusPendaftaran()]++;
        }

        // withCount: jumlah event per organisasi (organisasi tanpa event tetap muncul dengan 0)
        $organizations = Organization::withCount('events')
            ->orderByDesc('events_count')
            ->get();

        // avg: rata-rata event per organisasi
        $avgPerOrg = $organizations->isNotEmpty()
            ? round($organizations->avg('events_count'), 2)
            : 0;

        // withCount: jumlah event per tag
        $tags = Tag::withCount('events')
            ->orderByDesc('events_count')
            ->get();

        return view('admin.summary', [
            'totalEvents' => $totalEvents,
            'earliestDate' => $earliestDate,
            'latestDate' => $latestDate,
            'categories' => Event::CATEGORIES,
            'byCategory' => $byCategory,
            'statusCounts' => $statusCounts,
            'organizations' => $organizations,
            'avgPerOrg' => $avgPerOrg,
            'tags' => $tags,
        ]);
    }
}

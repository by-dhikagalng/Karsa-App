<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Organization;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class EventController extends Controller
{
    public function index(Request $request)
    {
        $validCategories = array_keys(Event::CATEGORIES);
        $selectedCategory = null;

        if ($request->has('category')) {
            $categoryInput = $request->query('category');

            // User memilih "Semua Kategori": hapus cookie    
            if ($categoryInput === '' || $categoryInput === null) {    
                Cookie::queue(Cookie::forget('last_category'));
            } elseif (in_array($categoryInput, $validCategories, true)) {
                
                $selectedCategory = $categoryInput;
                // Simpan kategori valid ke cookie selama 7 hari
                Cookie::queue('last_category', $selectedCategory, 60 * 24 * 7);
            }
        } else {
            // Jika tidak ada query ?category=, baca dari cookie
            $cookieCategory = $request->cookie('last_category');
            if ($cookieCategory && in_array($cookieCategory, $validCategories, true)) {
                $selectedCategory = $cookieCategory;
            }
        }

        $search = trim((string) $request->query('q'));

        $events = Event::with('organization', 'tags')
            ->when($selectedCategory, function ($query, $category) {
                return $query->where('category', $category);
            })
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('title', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhere('location', 'like', "%{$search}%")
                        ->orWhereHas('organization', function ($org) use ($search) {
                            $org->where('name', 'like', "%{$search}%");
                        });
                });
            })
            ->orderBy('event_date')
            ->paginate(6)
            ->withQueryString();

        return view('events.index', [
            'events' => $events,
            'categories' => Event::CATEGORIES,
            'selectedCategory' => $selectedCategory,
        ]);
    }

    public function show(Event $event)
    {
        $event->load('organization');

        return view('events.show', [
            'event' => $event,
        ]);
    }

    public function schedule(Request $request)
    {
        $validCategories = array_keys(Event::CATEGORIES);
        
        $monthInput = trim((string) $request->query('bulan'));
        $selectedMonth = preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $monthInput) === 1 ? $monthInput : null;

        $categoryInput = $request->query('category');
        $selectedCategory = in_array($categoryInput, $validCategories, true) ? $categoryInput : null;

        $selectedOrganization = trim((string) $request->query('organization'));

        // Daftar pilihan bulan & penyelenggara untuk dropdown filter dari database
        $monthExpression = DB::getDriverName() === 'sqlite'
            ? "strftime('%Y-%m', event_date)"
            : "DATE_FORMAT(event_date, '%Y-%m')";
        
        $monthOptions = Event::query()
            ->whereNotNull('event_date')
            ->selectRaw("DISTINCT {$monthExpression} as month")
            ->orderBy('month')
            ->pluck('month');

        $organizationOptions = Organization::whereHas('events')
            ->orderBy('name')
            ->pluck('name');

        // Base query filter (whereBetween) index friendly
        $filteredQuery = Event::query()
            ->whereNotNull('event_date')
            ->when($selectedMonth, function ($query, $monthValue) {
                $start = Carbon::createFromFormat('!Y-m', $monthValue)->startOfMonth();
                $end = $start->copy()->endOfMonth();
                
                $query->whereBetween('event_date', [$start, $end]);
            })
            ->when($selectedCategory, fn ($query, $cat) => $query->where('category', $cat))
            ->when($selectedOrganization !== '', function ($query) use ($selectedOrganization) {
                $query->whereHas('organization', fn ($org) => $org->where('name', $selectedOrganization));
            });

        // Hitung total tanggal unik & batasi halaman agar tidak keluar range (?page=99)
        $totalDates = (int) (clone $filteredQuery)
            ->selectRaw('COUNT(DISTINCT (event_date)) as total')
            ->value('total');

        $perPage = 10;
        $lastPage = max(1, (int) ceil($totalDates / $perPage));
        $page = min(max(1, Paginator::resolveCurrentPage()), $lastPage);

        // Ambil hanya tanggal untuk halaman aktif, lalu load event di rentang tanggal tersebut
        if ($totalDates === 0) {
            $groupedEvents = collect();
        } else {
            $pageDates = (clone $filteredQuery)
                ->selectRaw('DISTINCT DATE (event_date) as event_day')
                ->orderBy('event_day')
                ->forPage($page, $perPage)
                ->pluck('event_day');

            $groupedEvents = collect();

            if ($pageDates->isNotEmpty()) {
                $rangeStart = Carbon::createFromFormat('!Y-m-d', $pageDates->first())->startOfDay();
                $rangeEnd = Carbon::createFromFormat('!Y-m-d', $pageDates->last())->endOfDay();

                $events = (clone $filteredQuery)
                    ->with('organization')
                    ->whereBetween('event_date', [$rangeStart, $rangeEnd])
                    ->orderBy('event_date')
                    ->orderBy('id')
                    ->get();

                $groupedEvents = $events->groupBy(fn ($event) => $event->event_date->toDateString());
            }
        }

        $pagedGroups = (new LengthAwarePaginator (
            $groupedEvents,
            $totalDates,
            $perPage,
            $page,
            ['path' => $request->url()]))->withQueryString();

        return view('events.schedule', [
            'pagedGroups' => $pagedGroups,
            'categories' => Event::CATEGORIES,
            'monthOptions' => $monthOptions,
            'organizationOptions' => $organizationOptions,
            'month' => $selectedMonth,
            'category' => $selectedCategory,
            'organization' => $selectedOrganization,
            'hasFilter' => (bool) ($selectedMonth || $selectedCategory || $selectedOrganization !== ''),
            ]);
    }

    public function poster(Event $event)
    {
        $posterPath = ltrim(trim((string) $event->poster_path), '/');

        if ($posterPath === '') {
            abort(404, 'Poster tidak tersedia untuk event ini.');
        }

        $baseDir = realpath(public_path('posters'));
        $filePath = realpath(public_path($posterPath));

        if (! $baseDir || ! $filePath || ! str_starts_with($filePath, $baseDir . DIRECTORY_SEPARATOR) || ! is_file($filePath)) {
            abort(404, 'Berkas poster tidak ditemukan di server.');
        }

        $extension = pathinfo($filePath, PATHINFO_EXTENSION);
        $downloadName = $extension
            ? Str::slug($event->title) . '-poster.' . $extension
            : Str::slug($event->title) . '-poster';

        return response()->download($filePath, $downloadName);
    }

}

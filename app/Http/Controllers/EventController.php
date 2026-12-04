<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Organization;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Cookie;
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

        $events = Event::with('organization')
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
        $selectedMonth = preg_match('/^\d{4}-\d{2}$/', $monthInput) === 1 ? $monthInput : null;

        $categoryInput = $request->query('category');
        $selectedCategory = in_array($categoryInput, $validCategories, true) ? $categoryInput : null;

        $selectedOrganization = trim((string) $request->query('organization'));

        // Daftar pilihan bulan & penyelenggara untuk dropdown filter dari database
        $monthOptions = Event::select('event_date')
            ->orderBy('event_date')
            ->get()
            ->map(fn ($event) => $event->event_date->format('Y-m'))
            ->unique()
            ->values();

        $organizationOptions = Organization::whereHas('events')
            ->orderBy('name')
            ->pluck('name');
        
        // Ambil data event dari database sesuai filter + eager loading organization
        $events = Event::with('organization')
            ->when($selectedMonth, function ($query, $monthValue) {
                [$year, $monthNum] = explode('-', $monthValue);
                $query->whereYear('event_date', (int) $year)
                    ->whereMonth('event_date', (int) $monthNum);
            })
            ->when($selectedCategory, fn ($query, $cat) => $query->where('category', $cat))
            ->when($selectedOrganization !== '', function ($query) use ($selectedOrganization) {
                $query->whereHas('organization', fn ($org) => $org->where('name', $selectedOrganization));
            })
            ->orderBy('event_date')
            ->get();

        // Kelompokkan per tanggal pelaksanaan lalu paginate 10 tanggal per halaman 
        $groupedEvents = $events->groupBy(fn ($event) => $event->event_date->toDateString());

        $perPage = 10;
        $page = Paginator::resolveCurrentPage('page');

        $pagedGroups = (new LengthAwarePaginator(
            $groupedEvents->forPage($page, $perPage),
            $groupedEvents->count(),
            $perPage,
            $page,
            ['path' => $request->url()]
        ))->withQueryString();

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

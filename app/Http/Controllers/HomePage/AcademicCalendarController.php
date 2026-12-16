<?php

namespace App\Http\Controllers\HomePage;

use App\Http\Controllers\Controller;
use App\Models\AcademicCalendar;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AcademicCalendarController extends Controller
{
    public function index(Request $request)
    {
        $academicYear = $request->get('tahun', '2026/2027');
        $semester = $request->get('semester', 'all');
        $category = $request->get('kategori', 'all');

        $query = AcademicCalendar::where('academic_year', $academicYear);

        if ($semester !== 'all') {
            $query->where('semester', $semester);
        }

        if ($category !== 'all') {
            $query->where('category', $category);
        }

        // Kelompokkan per Bulan (Januari, Februari, dst)
        $events = $query->orderBy('start_date', 'asc')->get()->groupBy(function ($item) {
            return $item->start_date->translatedFormat('F Y');
        });

        $availableYears = AcademicCalendar::select('academic_year')
            ->distinct()
            ->orderByDesc('academic_year')
            ->pluck('academic_year');

        if ($availableYears->isEmpty()) {
            $availableYears = collect(['2026/2027']);
        }

        $currentMonth = Carbon::now()->startOfMonth();
        $endMonth = (clone $currentMonth)->endOfMonth();

        // Data agenda untuk mini kalender grid bulanan
        $monthEvents = AcademicCalendar::where(function ($q) use ($currentMonth, $endMonth) {
            $q->whereBetween('start_date', [$currentMonth, $endMonth])
                ->orWhereBetween('end_date', [$currentMonth, $endMonth])
                ->orWhere(function ($sub) use ($currentMonth, $endMonth) {
                    $sub->where('start_date', '<=', $currentMonth)
                        ->where('end_date', '>=', $endMonth);
                });
        })
            ->orderBy('start_date')
            ->get();

        return view('pages.landingpage.kalender-akademik', compact(
            'events',
            'academicYear',
            'semester',
            'category',
            'availableYears',
            'monthEvents'
        ));
    }

    public function grid(Request $request)
    {
        $now = Carbon::now();
        $year = (int) $request->get('year', $now->year);
        $month = (int) $request->get('month', $now->month);

        $activeDate = Carbon::createFromDate($year, $month, 1)->startOfMonth();
        $daysInMonth = $activeDate->daysInMonth;
        $startDayOfWeek = ($activeDate->dayOfWeek + 6) % 7; // Senin = 0, Minggu = 6

        $prevDate = (clone $activeDate)->subMonth();
        $nextDate = (clone $activeDate)->addMonth();

        $startMonth = (clone $activeDate)->startOfMonth();
        $endMonth = (clone $activeDate)->endOfMonth();

        $eventsForMonth = AcademicCalendar::where(function ($q) use ($startMonth, $endMonth) {
            $q->whereBetween('start_date', [$startMonth, $endMonth])
                ->orWhereBetween('end_date', [$startMonth, $endMonth])
                ->orWhere(function ($sub) use ($startMonth, $endMonth) {
                    $sub->where('start_date', '<=', $startMonth)
                        ->where('end_date', '>=', $endMonth);
                });
        })
            ->orderBy('start_date')
            ->get();

        $days = [];
        for ($d = 1; $d <= $daysInMonth; $d++) {
            $cellDate = Carbon::createFromDate($activeDate->year, $activeDate->month, $d);
            $dateCheck = $cellDate->toDateString();

            $matched = $eventsForMonth->filter(function ($ev) use ($dateCheck) {
                $s = $ev->start_date->toDateString();
                $e = ($ev->end_date ?? $ev->start_date)->toDateString();

                return $dateCheck >= $s && $dateCheck <= $e;
            })->values();

            $days[] = [
                'day' => $d,
                'is_today' => $cellDate->isSameDay($now),
                'is_sunday' => $cellDate->isSunday(),
                'date_label' => $cellDate->translatedFormat('l, d F Y'),
                'dot_color' => $matched->isNotEmpty() ? $matched->first()->color_code : null,
                'events' => $matched->map(fn ($e) => [
                    'title' => $e->title,
                    'category' => $e->category_label,
                    'date' => $e->formatted_date,
                    'color' => $e->color_code,
                    'description' => $e->description,
                ]),
            ];
        }

        $fallbackEvents = $eventsForMonth->take(2)->map(fn ($e) => [
            'title' => $e->title,
            'category' => $e->category_label,
            'date' => $e->formatted_date,
            'color' => $e->color_code,
            'description' => $e->description,
        ])->values();

        return response()->json([
            'month_title' => $activeDate->translatedFormat('F Y'),
            'start_day_offset' => $startDayOfWeek,
            'prev' => ['year' => $prevDate->year, 'month' => $prevDate->month],
            'next' => ['year' => $nextDate->year, 'month' => $nextDate->month],
            'days' => $days,
            'fallback_events' => $fallbackEvents,
        ]);
    }
}

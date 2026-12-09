<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicCalendar;
use Illuminate\Http\Request;

class AdminAcademicCalendarController extends Controller
{
    public function index(Request $request)
    {
        $academicYear = $request->get('tahun', 'all');
        $semester = $request->get('semester', 'all');
        $category = $request->get('kategori', 'all');
        $search = $request->get('q');

        $query = AcademicCalendar::query();

        if ($academicYear !== 'all') {
            $query->where('academic_year', $academicYear);
        }

        if ($semester !== 'all') {
            $query->where('semester', $semester);
        }

        if ($category !== 'all') {
            $query->where('category', $category);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $events = $query->orderBy('start_date', 'desc')
            ->paginate(15)
            ->withQueryString();

        $availableYears = AcademicCalendar::select('academic_year')
            ->distinct()
            ->orderByDesc('academic_year')
            ->pluck('academic_year');

        return view('pages.admin.kalender-akademik.index', compact(
            'events',
            'academicYear',
            'semester',
            'category',
            'search',
            'availableYears'
        ));
    }

    public function create()
    {
        return view('pages.admin.kalender-akademik.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validateEvent($request);
        AcademicCalendar::create($validated);

        return redirect()->route('admin.kalender.index')
            ->with('status', 'Agenda kalender akademik berhasil ditambahkan.');
    }

    public function edit(AcademicCalendar $kalender)
    {
        return view('pages.admin.kalender-akademik.edit', compact('kalender'));
    }

    public function update(Request $request, AcademicCalendar $kalender)
    {
        $validated = $this->validateEvent($request);
        $kalender->update($validated);

        return redirect()->route('admin.kalender.index')
            ->with('status', 'Agenda kalender akademik berhasil diperbarui.');
    }

    public function destroy(AcademicCalendar $kalender)
    {
        $kalender->delete();

        return back()->with('status', 'Agenda kalender akademik berhasil dihapus.');
    }

    private function validateEvent(Request $request): array
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'academic_year' => 'required|string|max:20',
            'semester' => 'required|in:Ganjil,Genap',
            'category' => 'required|in:ujian,libur,kegiatan,ppdb,rapor',
            'color_code' => ['required', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'],
        ], [
            'title.required' => 'Judul agenda wajib diisi.',
            'start_date.required' => 'Tanggal mulai wajib diisi.',
            'end_date.after_or_equal' => 'Tanggal selesai tidak boleh lebih awal dari tanggal mulai.',
            'color_code.regex' => 'Kode warna harus berformat hex (contoh: #0055A5).',
        ]);

        $data['is_highlight'] = $request->boolean('is_highlight');

        return $data;
    }
}

<?php

namespace App\Http\Controllers\HomePage;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class LayananController extends Controller
{
    public function index()
    {
        // Daftar link langsung di controller (tanpa config / .env)
        $academicSystems = collect([
            'e-Rapor' => [
                'url' => 'http://103.144.252.118:8239/',
                'external' => true,
            ],
            'e-Learning' => [
                'url' => 'http://103.144.252.118/',
                'external' => true,
            ],
            'e-Library' => [
                'url' => 'http://103.144.252.118:86/elibrary/',
                'external' => true,
            ],
            'Formulir' => [
                'url' => url('http://103.144.252.118:2025/sims'),
                'external' => true,
            ],
        ]);

        // Opsional: timpa atau tambah dari tabel navigation_menus jika tersedia
        if (Schema::hasTable('navigation_menus')) {
            $dbMenus = DB::table('navigation_menus')
                ->where('is_active', true)
                ->whereNotNull('url')
                ->orderBy('order')
                ->get();

            foreach ($dbMenus as $menu) {
                $isExternal = Str::startsWith($menu->url, ['http://', 'https://']);
                $academicSystems->put($menu->label, [
                    'url' => $menu->url,
                    'external' => (bool) ($menu->open_in_new_tab || $isExternal),
                ]);
            }
        }

        $facilities = [
            ['label' => 'Koperasi Siswa', 'url' => url('/fasilitas/koperasi-siswa')],
            ['label' => 'Laboratorium Biologi', 'url' => url('/fasilitas/laboratorium-biologi')],
            ['label' => 'Laboratorium Kimia', 'url' => url('/fasilitas/laboratorium-kimia')],
            ['label' => 'Laboratorium Komputer', 'url' => url('/fasilitas/laboratorium-komputer')],
            ['label' => 'Laboratorium Multimedia', 'url' => url('/fasilitas/laboratorium-multimedia')],
        ];

        return view('pages.landingpage.layanan.layanan', [
            'academicSystems' => $academicSystems->all(),
            'facilities' => $facilities,
        ]);
    }

    public function storeFeedback(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'contact' => ['required', 'string', 'max:150'],
            'message' => ['required', 'string', 'max:2000'],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'contact.required' => 'Email atau nomor WhatsApp wajib diisi.',
            'message.required' => 'Isi pengaduan atau saran wajib diisi.',
        ]);

        Log::info('Pengaduan Layanan SMAN 1 Pare', $validated);

        return redirect()
            ->route('layanan.index')
            ->with('status', 'Terima kasih, pengaduan atau saran Anda telah diterima.')
            ->withFragment('pengaduan');
    }
}

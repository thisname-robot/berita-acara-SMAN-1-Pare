<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Encoders\WebpEncoder;
use Intervention\Image\ImageManager;

class AdminUserController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->input('q', ''));
        $role = $request->input('role', 'all');

        $users = User::query()
            ->withCount('articles')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when(in_array($role, ['admin', 'editor', 'writer'], true), function ($query) use ($role) {
                $query->where('role', $role);
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $roleCounts = User::query()
            ->selectRaw('role, COUNT(*) as total')
            ->groupBy('role')
            ->pluck('total', 'role');

        return view('pages.admin.users.index', [
            'users' => $users,
            'totalUsers' => (int) $roleCounts->sum(),
            'totalAdmins' => (int) ($roleCounts['admin'] ?? 0),
            'totalEditors' => (int) ($roleCounts['editor'] ?? 0),
            'totalWriters' => (int) ($roleCounts['writer'] ?? 0),
            'filters' => [
                'q' => $search,
                'role' => $role,
            ],
        ]);
    }

    public function create()
    {
        return view('pages.admin.users.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:190', Rule::unique('users', 'email')],
            'role' => ['required', Rule::in(['admin', 'editor', 'writer'])],
            'password' => ['required', 'confirmed', Password::min(8)],
            'avatar' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:4096',
                'dimensions:min_width=200,min_height=200',
            ],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.unique' => 'Email tersebut sudah terdaftar.',
            'role.in' => 'Peran pengguna harus admin, editor, atau writer.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'avatar.image' => 'Foto profil harus berupa gambar (JPG, PNG, atau WebP).',
            'avatar.max' => 'Ukuran foto profil maksimal 4 MB.',
            'avatar.dimensions' => 'Resolusi foto profil minimal 200x200 piksel agar tidak pecah.',
        ]);

        $avatarPath = null;

        try {
            if ($request->hasFile('avatar')) {
                $avatarPath = $this->uploadAvatar($request->file('avatar'));
            }

            User::create([
                'name' => $validated['name'],
                'email' => mb_strtolower(trim($validated['email'])),
                'password' => $validated['password'],
                'role' => $validated['role'],
                'avatar' => $avatarPath,
            ]);
        } catch (\Throwable $e) {
            if ($avatarPath && Storage::disk('public')->exists($avatarPath)) {
                Storage::disk('public')->delete($avatarPath);
            }
            throw $e;
        }

        return redirect()
            ->route('admin.users.index')
            ->with('status', 'Akun pengguna baru berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        return view('pages.admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => [
                'required',
                'string',
                'email',
                'max:190',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'role' => ['required', Rule::in(['admin', 'editor', 'writer'])],
            'password' => ['nullable', 'confirmed', Password::min(8)],
            'avatar' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:4096',
                'dimensions:min_width=200,min_height=200',
            ],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.unique' => 'Email tersebut sudah terdaftar.',
            'role.in' => 'Peran pengguna harus admin, editor, atau writer.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'avatar.image' => 'Foto profil harus berupa gambar (JPG, PNG, atau WebP).',
            'avatar.max' => 'Ukuran foto profil maksimal 4 MB.',
            'avatar.dimensions' => 'Resolusi foto profil minimal 200x200 piksel agar tidak pecah.',
        ]);

        $oldAvatar = $user->avatar;
        $newAvatar = $oldAvatar;

        try {
            if ($request->hasFile('avatar')) {
                $newAvatar = $this->uploadAvatar($request->file('avatar'));
            }

            $payload = [
                'name' => $validated['name'],
                'email' => mb_strtolower(trim($validated['email'])),
                'role' => $validated['role'],
                'avatar' => $newAvatar,
            ];

            if (! empty($validated['password'])) {
                $payload['password'] = $validated['password'];
            }

            $user->update($payload);
        } catch (\Throwable $e) {
            if ($newAvatar && $newAvatar !== $oldAvatar && Storage::disk('public')->exists($newAvatar)) {
                Storage::disk('public')->delete($newAvatar);
            }
            throw $e;
        }

        if ($request->hasFile('avatar') && $oldAvatar && $oldAvatar !== $newAvatar) {
            Storage::disk('public')->delete($oldAvatar);
        }

        return redirect()
            ->route('admin.users.index')
            ->with('status', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        if (auth()->id() === $user->id) {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'Anda tidak dapat menghapus akun yang sedang digunakan.');
        }

        $oldAvatar = $user->avatar;
        $user->delete();

        if ($oldAvatar && Storage::disk('public')->exists($oldAvatar)) {
            Storage::disk('public')->delete($oldAvatar);
        }

        return redirect()
            ->route('admin.users.index')
            ->with('status', 'Akun pengguna berhasil dihapus.');
    }

    /**
     * Proses upload avatar: crop 1:1 512x512 WebP via Intervention Image v4,
     * dengan fallback simpan file asli jika encoding gagal.
     */
    private function uploadAvatar(UploadedFile $file): string
    {
        try {
            $filename = 'avatars/'.Str::uuid().'.webp';
            $manager = ImageManager::usingDriver(Driver::class);

            $encoded = $manager->decode($file->getRealPath())
                ->cover(512, 512)
                ->encode(new WebpEncoder(quality: 85));

            Storage::disk('public')->put($filename, (string) $encoded);

            return $filename;
        } catch (\Throwable) {
            return $file->store('avatars', 'public');
        }
    }
}

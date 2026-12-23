<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Encoders\WebpEncoder;
use Intervention\Image\ImageManager;

class AdminProfileController extends Controller
{
    public function index()
    {
        /** @var User|null $user */
        $user = Auth::user();

        if (! $user instanceof User) {
            abort(401);
        }

        $articleStats = $user->articles()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $totalArticles = (int) $articleStats->sum();
        $publishedCount = (int) ($articleStats['published'] ?? 0);
        $pendingCount = (int) ($articleStats['pending'] ?? 0);
        $revisionCount = (int) ($articleStats['revision_needed'] ?? 0);
        $totalViews = (int) $user->articles()->sum('views_count');

        return view('pages.admin.profile', [
            'user' => $user,
            'totalArticles' => $totalArticles,
            'publishedCount' => $publishedCount,
            'pendingCount' => $pendingCount,
            'revisionCount' => $revisionCount,
            'totalViews' => $totalViews,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        /** @var User|null $authUser */
        $authUser = Auth::user();

        if (! $authUser instanceof User) {
            abort(401);
        }

        $userId = (int) $authUser->getKey();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => [
                'required',
                'string',
                'email',
                'max:190',
                Rule::unique(User::class, 'email')->ignore($userId),
            ],
            'current_password' => ['nullable', 'required_with:password', 'current_password'],
            'password' => ['nullable', 'confirmed', Password::min(8)],
            'remove_avatar' => ['nullable', 'boolean'],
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
            'email.unique' => 'Email tersebut sudah digunakan akun lain.',
            'current_password.required_with' => 'Kata sandi saat ini wajib diisi untuk mengganti kata sandi.',
            'current_password.current_password' => 'Kata sandi saat ini tidak sesuai.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'avatar.image' => 'Foto profil harus berupa gambar (JPG, PNG, atau WebP).',
            'avatar.max' => 'Ukuran foto profil maksimal 4 MB.',
            'avatar.dimensions' => 'Resolusi foto profil minimal 200x200 piksel agar tidak pecah.',
        ]);

        $normalizedEmail = mb_strtolower(trim((string) $validated['email']));
        $removeAvatar = $request->boolean('remove_avatar');
        $newAvatar = null;
        $oldAvatar = null;

        try {
            if ($request->hasFile('avatar')) {
                $uploaded = $request->file('avatar');
                if ($uploaded !== null) {
                    $newAvatar = $this->uploadAvatar($uploaded);
                }
            }

            DB::transaction(function () use (
                $userId,
                $validated,
                $normalizedEmail,
                $removeAvatar,
                $newAvatar,
                &$oldAvatar
            ): void {
                /** @var User $user */
                $user = User::query()->whereKey($userId)->lockForUpdate()->firstOrFail();
                $oldAvatar = $user->avatar;

                $avatarPath = $oldAvatar;
                if ($newAvatar !== null) {
                    $avatarPath = $newAvatar;
                } elseif ($removeAvatar) {
                    $avatarPath = null;
                }

                $payload = [
                    'name' => trim((string) $validated['name']),
                    'email' => $normalizedEmail,
                    'avatar' => $avatarPath,
                ];

                if (! empty($validated['password'])) {
                    $payload['password'] = $validated['password'];
                }

                $user->update($payload);
            });
        } catch (\Throwable $e) {
            if (is_string($newAvatar) && Storage::disk('public')->exists($newAvatar)) {
                Storage::disk('public')->delete($newAvatar);
            }

            throw $e;
        }

        $shouldDeleteOld = is_string($oldAvatar) && $oldAvatar !== '' && (
            (is_string($newAvatar) && $newAvatar !== $oldAvatar) ||
            ($newAvatar === null && $removeAvatar)
        );

        if ($shouldDeleteOld && Storage::disk('public')->exists($oldAvatar)) {
            Storage::disk('public')->delete($oldAvatar);
        }

        return redirect()
            ->route('admin.profile.index')
            ->with('status', 'Profil akun berhasil diperbarui.');
    }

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

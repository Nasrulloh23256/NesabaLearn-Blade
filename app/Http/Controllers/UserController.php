<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUserRequest;
use App\Http\Requests\UpdatePasswordRequest;
use App\Http\Requests\UpdateProfileRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Models\User;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

/**
 * Menangani manajemen akun pengguna dan pengaturan profil personal.
 */
class UserController extends Controller
{
    /**
     * Menampilkan daftar pengguna yang terdaftar.
     */
    public function index()
    {
        $users = User::latest()->paginate(10);

        return view('apps.users.index', compact('users'));
    }

    /**
     * Menampilkan form pembuatan pengguna baru.
     */
    public function create()
    {
        return view('apps.users.create');
    }

    /**
     * Menyimpan pengguna baru ke sistem beserta hash kata sandinya.
     */
    public function store(StoreUserRequest $request)
    {
        $data = $request->validated();
        $data['password'] = Hash::make($data['password']);

        User::create($data);

        return redirect()->route('users.index')
            ->with('success', 'Pengguna berhasil ditambahkan.');
    }

    /**
     * Menampilkan detail satu pengguna tertentu.
     */
    public function show(User $user)
    {
        return view('apps.users.show', compact('user'));
    }

    /**
     * Menampilkan form pengeditan data pengguna.
     */
    public function edit(User $user)
    {
        return view('apps.users.edit', compact('user'));
    }

    /**
     * Memperbarui data pengguna, termasuk opsi mengganti kata sandi.
     */
    public function update(UpdateUserRequest $request, User $user)
    {
        $data = $request->validated();

        if (isset($data['password'])) {
            $data['password'] = Hash::make($data['password']);
        } else {
            unset($data['password']);
        }

        $user->update($data);

        return redirect()->route('users.index')
            ->with('success', 'Pengguna berhasil diperbarui.');
    }

    /**
     * Menghapus pengguna dari database.
     */
    public function destroy(User $user)
    {
        $user->delete();

        return redirect()->route('users.index')
            ->with('success', 'Pengguna berhasil dihapus.');
    }

    /**
     * Menampilkan halaman profil pengguna aktif.
     */
    public function profile()
    {
        $this->ensurePublicStorageCopy(optional(auth()->user())->photo);

        return view('apps.users.profile');
    }

    /**
     * Memperbarui profil pengguna serta menangani unggahan foto baru.
     */
    public function updateProfile(UpdateProfileRequest $request)
    {
        try {
            $validated = $request->validated();

            if ($request->hasFile('photo')) {
                // Hapus foto lama agar storage tetap bersih sebelum menyimpan yang baru.
                if ($request->user()->photo) {
                    Storage::disk('public')->delete($request->user()->photo);
                    $this->deletePublicStorageCopy($request->user()->photo);
                }

                // Simpan foto baru ke disk publik dan buat salinan untuk akses langsung.
                $validated['photo'] = Storage::disk('public')->put(User::PHOTO_PATH, $validated['photo']);
                $this->mirrorToPublicStorage($validated['photo']);
            }

            $request->user()->update($validated);
            
            return redirect()->route('profile')
            ->with('success', 'Profil berhasil diperbarui.');
        } catch (\Exception $e) {
            Log::error('Profil gagal diperbarui.', [
                'error' => $e->getMessage(),
            ]);

            return redirect()->route('profile')
            ->with('error', 'Profil gagal diperbarui.');
        }
    }

    /**
     * Menampilkan form penggantian kata sandi.
     */
    public function changePassword()
    {
        return view('apps.users.change-password');
    }

    /**
     * Memperbarui kata sandi pengguna yang sedang login.
     */
    public function updatePassword(UpdatePasswordRequest $request)
    {
        $request->user()->update([
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('profile.password.edit')
            ->with('success', 'Password berhasil diperbarui.');
    }

    /**
     * Menyalin foto profil dari disk publik ke public/storage agar bisa diakses tanpa symlink.
     */
    protected function mirrorToPublicStorage(string $relativePath): void
    {
        if (!Storage::disk('public')->exists($relativePath)) {
            return;
        }

        try {
            $source = Storage::disk('public')->path($relativePath);
            $destination = public_path('storage/' . $relativePath);
            File::ensureDirectoryExists(dirname($destination));
            File::copy($source, $destination);
        } catch (\Throwable $th) {
            Log::warning('Gagal melakukan mirror foto profil ke direktori public.', [
                'error' => $th->getMessage(),
            ]);
        }
    }

    /**
     * Menghapus salinan foto profil yang berada pada direktori public/storage.
     */
    protected function deletePublicStorageCopy(string $relativePath): void
    {
        try {
            $mirroredPath = public_path('storage/' . $relativePath);
            if (File::exists($mirroredPath)) {
                File::delete($mirroredPath);
            }
        } catch (\Throwable $th) {
            Log::warning('Gagal menghapus mirror foto profil dari direktori public.', [
                'error' => $th->getMessage(),
            ]);
        }
    }

    /**
     * Memastikan salinan foto profil tersedia ketika profil diakses kembali.
     */
    protected function ensurePublicStorageCopy(?string $relativePath): void
    {
        if (!$relativePath) {
            return;
        }

        $mirroredPath = public_path('storage/' . $relativePath);
        if (!File::exists($mirroredPath) && Storage::disk('public')->exists($relativePath)) {
            $this->mirrorToPublicStorage($relativePath);
        }
    }
}

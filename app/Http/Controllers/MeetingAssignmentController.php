<?php

namespace App\Http\Controllers;

use App\Models\Meeting;
use App\Models\MeetingAssignment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use ZipArchive;

/**
 * Mengatur seluruh alur pengumpulan dan pengelolaan tugas meeting.
 */
class MeetingAssignmentController extends Controller
{
    /**
     * Menyimpan atau memperbarui pengumpulan tugas untuk sebuah meeting.
     */
    public function store(Request $request, Meeting $meeting)
    {
        $user = $request->user();

        // Validasi deskripsi dan file yang diunggah oleh peserta.
        $request->validate([
            'description' => ['nullable', 'string', 'max:2000'],
            'file' => ['required', 'file', 'max:204800'],
        ], [
            'file.max' => 'Ukuran berkas tidak boleh lebih dari 200MB.',
        ]);

        // Simpan file ke storage publik menggunakan direktori standar dari model.
        $file = $request->file('file');
        $path = Storage::disk('public')->putFile(MeetingAssignment::FILE_PATH, $file);

        // Ambil data tugas yang sudah ada untuk user agar bisa memperbarui jika ditemukan.
        $assignment = MeetingAssignment::where('meeting_id', $meeting->id)
            ->where('user_id', $user->id)
            ->first();

        if ($assignment) {
            // Hapus file lama jika ada agar tidak menumpuk di storage.
            if ($assignment->file_path && Storage::disk('public')->exists($assignment->file_path)) {
                Storage::disk('public')->delete($assignment->file_path);
                $this->deletePublicStorageCopy($assignment->file_path);
            }

            // Isi ulang atribut tugas dengan data terbaru dari request.
            $assignment->fill([
                'description' => $request->input('description'),
                'file_path' => $path,
                'original_name' => $file->getClientOriginalName(),
                'mime_type' => $file->getClientMimeType(),
                'file_size' => $file->getSize(),
                'submitted_at' => now(),
            ]);
            $assignment->save();
        } else {
            // Buat entri baru jika user belum pernah mengumpulkan tugas sebelumnya.
            $assignment = MeetingAssignment::create([
                'meeting_id' => $meeting->id,
                'user_id' => $user->id,
                'description' => $request->input('description'),
                'file_path' => $path,
                'original_name' => $file->getClientOriginalName(),
                'mime_type' => $file->getClientMimeType(),
                'file_size' => $file->getSize(),
                'submitted_at' => now(),
            ]);
        }

        // Buat salinan file ke direktori public/storage agar bisa diakses secara publik.
        $this->mirrorToPublicStorage($assignment->file_path);

        return back()->with('success', 'Tugas meeting berhasil dikumpulkan.');
    }

    /**
     * Mengunduh file tugas milik peserta untuk meeting tertentu.
     */
    public function download(Meeting $meeting, MeetingAssignment $assignment)
    {
        // Pastikan tugas yang diminta sesuai dengan meeting yang diakses.
        if ($assignment->meeting_id !== $meeting->id) {
            abort(404);
        }

        $user = Auth::user();
        // Batasi akses hanya untuk pemilik tugas atau admin.
        if ($user->id !== $assignment->user_id && $user->role !== 'admin') {
            abort(403);
        }

        // Gagal jika file sudah tidak tersedia pada storage.
        if (!Storage::disk('public')->exists($assignment->file_path)) {
            abort(404, 'File tidak ditemukan.');
        }

        return Storage::disk('public')->download($assignment->file_path, $assignment->original_name);
    }

    /**
     * Menghapus pengumpulan tugas milik peserta.
     */
    public function destroy(Meeting $meeting, MeetingAssignment $assignment)
    {
        // Lindungi agar tugas yang dihapus sesuai dengan konteks meeting.
        if ($assignment->meeting_id !== $meeting->id) {
            abort(404);
        }

        $user = Auth::user();
        // Hanya pemilik tugas atau admin yang boleh menghapus.
        if ($user->id !== $assignment->user_id && $user->role !== 'admin') {
            abort(403);
        }

        // Hapus file fisik dari storage beserta salinannya.
        if ($assignment->file_path && Storage::disk('public')->exists($assignment->file_path)) {
            Storage::disk('public')->delete($assignment->file_path);
            $this->deletePublicStorageCopy($assignment->file_path);
        }

        $assignment->delete();

        return back()->with('success', 'Tugas meeting berhasil dihapus.');
    }

    /**
     * Mengunduh seluruh pengumpulan tugas dalam satu arsip ZIP (khusus admin).
     */
    public function downloadAll(Meeting $meeting)
    {
        $user = Auth::user();
        // Pembatasan akses, hanya admin yang bisa mengambil semua tugas.
        if (!$user || $user->role !== 'admin') {
            abort(403);
        }

        // Ambil daftar semua tugas yang sudah dikumpulkan.
        $assignments = $meeting->assignments()->get();
        if ($assignments->isEmpty()) {
            return back()->with('error', 'Belum ada pengumpulan tugas untuk meeting ini.');
        }

        // Pastikan ekstensi ZipArchive tersedia di server.
        if (!class_exists(ZipArchive::class)) {
            return back()->with('error', 'Fitur download semua tugas membutuhkan ekstensi PHP ZipArchive. Aktifkan ext-zip pada konfigurasi PHP Anda kemudian coba kembali.');
        }

        $zip = new ZipArchive();
        $folder = storage_path('app/temp');
        // Buat folder sementara untuk menyimpan arsip.
        File::ensureDirectoryExists($folder);

        $zipFileName = Str::slug($meeting->title ?? 'meeting') . '-assignments.zip';
        $zipPath = $folder . DIRECTORY_SEPARATOR . $zipFileName;

        // Gagal menyiapkan arsip dihentikan dengan pesan kesalahan.
        if ($zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            return back()->with('error', 'Gagal menyiapkan arsip tugas.');
        }

        foreach ($assignments as $assignment) {
            // Lewati entri yang tidak memiliki file valid.
            if (!$assignment->file_path || !Storage::disk('public')->exists($assignment->file_path)) {
                continue;
            }

            // Gunakan nama user sebagai folder untuk memudahkan identifikasi di arsip.
            $userName = Str::slug(optional($assignment->user)->name ?? 'user');
            $original = $assignment->original_name ?? basename($assignment->file_path);
            $internalName = $userName ? $userName . '/' . $original : $original;

            $zip->addFile(Storage::disk('public')->path($assignment->file_path), $internalName);
        }

        $zip->close();

        return response()->download($zipPath)->deleteFileAfterSend(true);
    }

    /**
     * Membuat salinan file yang tersimpan di storage publik ke direktori public/storage.
     */
    protected function mirrorToPublicStorage(string $relativePath): void
    {
        // Jika file utama tidak ada, salinan tidak perlu dibuat.
        if (!Storage::disk('public')->exists($relativePath)) {
            return;
        }

        try {
            $source = Storage::disk('public')->path($relativePath);
            $destination = public_path('storage/' . $relativePath);
            // Pastikan struktur folder untuk salinan file telah tersedia.
            File::ensureDirectoryExists(dirname($destination));
            // Salin file ke direktori publik agar dapat diakses asset-nya.
            File::copy($source, $destination);
        } catch (\Throwable $th) {
            report($th);
        }
    }

    /**
     * Menghapus salinan file yang berada pada direktori public/storage.
     */
    protected function deletePublicStorageCopy(string $relativePath): void
    {
        try {
            $mirroredPath = public_path('storage/' . $relativePath);
            // Hanya hapus jika salinan fisik benar-benar ada.
            if (File::exists($mirroredPath)) {
                File::delete($mirroredPath);
            }
        } catch (\Throwable $th) {
            report($th);
        }
    }
}

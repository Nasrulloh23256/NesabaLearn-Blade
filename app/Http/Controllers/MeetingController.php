<?php

namespace App\Http\Controllers;

use App\Models\Meeting;
use App\Http\Requests\StoreMeetingRequest;
use App\Http\Requests\UpdateMeetingRequest;
use App\Models\MeetingAttachment;
use App\Models\User;
use App\Notifications\NewMeetingNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;

/**
 * Mengelola lifecycle data meeting, termasuk pencarian, pembuatan, pembaruan, dan penghapusan.
 */
class MeetingController extends Controller
{
    /**
     * Menampilkan daftar meeting dengan opsi filter tipe dan pencarian kata kunci.
     */
    public function index(Request $request)
    {
        $meetings = Meeting::query()
            ->when($request->search, function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->search . '%');
            })
            ->when($request->type, function ($query) use ($request) {
                $query->where('type', $request->type);
            })
            ->orderBy('meeting_date', 'desc')
            ->paginate($request->per_page ?? 10);

        return view('apps.meetings.index', compact('meetings'));
    }

    /**
     * Menampilkan form pembuatan meeting baru.
     */
    public function create()
    {
        return view('apps.meetings.create');
    }

    /**
     * Menyimpan meeting baru lengkap dengan lampiran serta notifikasi ke pengguna.
     */
    public function store(StoreMeetingRequest $request)
    {
        $meeting = null;

        try {
            DB::beginTransaction();

            // Validasi data yang diterima dari form.
            $validated = $request->validated();
            unset($validated['attachments']);

            // Buat entitas meeting baru dari data terverifikasi.
            $meeting = Meeting::make($validated);
            $meeting->saveOrFail();

            // Proses upload file lampiran bila tersedia.
            if ($request->hasFile('attachments')) {
                foreach ($request->file('attachments') as $attachment) {
                    $path = Storage::disk('public')->put(MeetingAttachment::FILE_PATH, $attachment);

                    // Simpan metadata lampiran ke database melalui relasi.
                    $meeting->attachments()->create([
                        'title' => $attachment->getClientOriginalName(),
                        'type' => $attachment->getClientMimeType(),
                        'path' => $path,
                    ]);
                }
            }

            DB::commit();

            $this->sendNewMeetingNotification($meeting);
        } catch (\Exception $e) {
            // Catat setiap kegagalan ke log untuk memudahkan debugging.
            Log::error($e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);

            DB::rollBack();

            return redirect()->route('meetings.index')->with([
                'error' => 'Gagal membuat pertemuan'
            ]);
        }

        return redirect()->route('meetings.index')->with([
            'success' => 'Pertemuan berhasil dibuat',
        ]);
    }

    /**
     * Menampilkan detail sebuah meeting beserta relasi pentingnya.
     */
    public function show(Meeting $meeting)
    {
        $meeting->load([
            'attachments',
            'materials',
            'attendances.user',
            'quizzes.questions.options',
            'assignments.user',
        ]);

        $assignments = $meeting->assignments()
            ->with('user')
            ->latest('submitted_at')
            ->latest()
            ->get();

        $userAssignments = collect();
        if (auth()->check()) {
            $userAssignments = $assignments->where('user_id', auth()->id())->values();
        }

        return view('apps.meetings.show', [
            'meeting' => $meeting,
            'assignments' => $assignments,
            'userAssignments' => $userAssignments,
        ]);
    }

    /**
     * Menampilkan form pengeditan meeting.
     */
    public function edit(Meeting $meeting)
    {
        return view('apps.meetings.edit', compact('meeting'));
    }

    /**
     * Memperbarui data meeting, termasuk mengganti lampiran bila diunggah ulang.
     */
    public function update(UpdateMeetingRequest $request, Meeting $meeting)
    {
        try {
            // Awali transaksi agar perubahan konsisten.
            DB::beginTransaction();

            // Ambil data yang telah divalidasi.
            $validated = $request->validated();

            // Terapkan pembaruan ke entitas meeting.
            $meeting->fill($validated);
            $meeting->saveOrFail();

            // Pembaruan lampiran bila ada upload file baru.
            if ($request->hasFile('attachments')) {
                // Hapus file lama untuk menghindari penumpukan.
                foreach ($meeting->attachments as $attachment) {
                    Storage::disk('public')->delete($attachment->path);

                    $attachment->deleteOrFail();
                }

                foreach ($request->file('attachments') as $attachment) {
                    $validated['attachments'][] = [
                        'title' => $attachment->getClientOriginalName(),
                        'type' => $attachment->getClientMimeType(),
                        'path' => Storage::disk('public')->put(MeetingAttachment::FILE_PATH, $attachment),
                    ];
                }
            }

            // Komit perubahan ke database.
            DB::commit();

            return redirect()->route('meetings.index')->with([
                'success' => 'Berhasi update pertemuan'
            ]);
        } catch (\Exception $e) {
            Log::error($e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);

            // Batalkan seluruh perubahan jika terjadi error.
            DB::rollBack();

            return redirect()->route('meetings.index')->with([
                'error' => 'Gagal melakukan update pertemuan'
            ]);
        }
    }

    /**
     * Menghapus meeting beserta seluruh lampiran yang tersimpan.
     */
    public function destroy(Meeting $meeting)
    {
        try {
            // Awali transaksi untuk memastikan penghapusan atomik.
            DB::beginTransaction();

            // Hapus file lampiran dari storage dan database.
            foreach ($meeting->attachments as $attachment) {
                Storage::disk('public')->delete($attachment->path);

                $attachment->deleteOrFail();
            }

            $meeting->deleteOrFail();

            // Selesaikan transaksi setelah semua langkah berhasil.
            DB::commit();

            return redirect()->route('meetings.index')->with([
                'success' => 'Berhasil menghapus pertemuan'
            ]);
        } catch (\Exception $e) {
            Log::error($e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);

            // Kembalikan database ke kondisi sebelumnya bila gagal.
            DB::rollBack();

            return redirect()->route('meetings.index')->with([
                'error' => 'Gagal menghapus pertemuan'
            ]);
        }
    }

    /**
     * Mengirim notifikasi meeting baru untuk seluruh pengguna role user.
     */
    protected function sendNewMeetingNotification(Meeting $meeting): void
    {
        try {
            $users = User::where('role', 'user')->get();

            if ($users->isNotEmpty()) {
                Notification::send($users, new NewMeetingNotification($meeting));
            }
        } catch (\Throwable $e) {
            Log::warning('Gagal mengirim notifikasi meeting baru', [
                'meeting_id' => $meeting->id,
                'error' => $e->getMessage(),
            ]);
        }
    }
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Meeting;
use App\Models\MeetingMaterial;
use App\Http\Requests\StoreMeetingMaterialRequest;
use App\Http\Requests\UpdateMeetingMaterialRequest;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

/**
 * Menangani CRUD materi pendukung dalam sebuah meeting.
 */
class MeetingMaterialController extends Controller
{
    /**
     * Menampilkan daftar materi dengan pencarian dan pagination.
     */
    public function index(Request $request)
    {
        $meetingMaterials = MeetingMaterial::query()
            ->when($request->has('search'), function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->search . '%');
            })
            ->paginate($request->per_page ?? 10);

        return view('apps.meeting-materials.index', compact('meetingMaterials'));
    }

    /**
     * Menampilkan form pembuatan materi baru.
     */
    public function create(Meeting $meeting)
    {
        return view('apps.meetings.materials.create', compact('meeting'));
    }

    /**
     * Menyimpan materi baru ke database serta file storage bila diperlukan.
     */
    public function store(StoreMeetingMaterialRequest $request, Meeting $meeting)
    {
        try {
            DB::beginTransaction();

            $material = new MeetingMaterial();
            $material->meeting_id = $meeting->id;
            $material->name = $request->name;
            $material->type = $request->type;

            if ($request->type === 'video' && $request->hasFile('content')) {
                $file = $request->file('content');
                $path = $file->store('meeting-materials/videos', 'public');
                $material->content = $path;
            } else {
                $material->content = $request->content;
            }

            $material->save();

            DB::commit();

            return redirect()->route('meetings.materials.show', [$meeting->id, $material->id])->with('success', 'Materi berhasil ditambahkan.');
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()->with('error', 'Terjadi kesalahan saat menambahkan materi.');
        }
    }

    /**
     * Menampilkan detail materi untuk meeting tertentu.
     */
    public function show(Meeting $meeting, MeetingMaterial $material)
    {
        $streamUrl = null;
        $mimeType = null;

        if ($material->type === 'video' && Storage::disk('public')->exists($material->content)) {
            $streamUrl = route('meetings.materials.stream', [$meeting->id, $material->id]);
            $mimeType = Storage::disk('public')->mimeType($material->content) ?? 'video/mp4';
        }

        return view('apps.meetings.materials.show', compact('meeting', 'material', 'streamUrl', 'mimeType'));
    }

    /**
     * Menampilkan form pengeditan materi.
     */
    public function edit(Meeting $meeting, MeetingMaterial $material)
    {
        return view('apps.meetings.materials.edit', compact('meeting', 'material'));
    }

    /**
     * Memperbarui isi materi serta memperbarui file jika ada perubahan.
     */
    public function update(UpdateMeetingMaterialRequest $request, Meeting $meeting, MeetingMaterial $material)
    {
        try {
            DB::beginTransaction();

            $material->name = $request->name;
            $material->type = $request->type;

            if ($request->type === 'video' && $request->hasFile('content')) {
                // Hapus file video lama jika ada
                if ($material->type === 'video' && Storage::disk('public')->exists($material->content)) {
                    Storage::disk('public')->delete($material->content);
                }

                $file = $request->file('content');
                $path = $file->store('meeting-materials/videos', 'public');
                $material->content = $path;
            } elseif ($request->type === 'content' || !$request->hasFile('content')) {
                $material->content = $request->content;
            }

            $material->save();

            DB::commit();

            return redirect()->route('meetings.materials.show', [$meeting->id, $material->id])->with('success', 'Materi berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()->with('error', 'Terjadi kesalahan saat memperbarui materi.');
        }
    }

    /**
     * Menghapus materi termasuk file lampiran videonya jika ada.
     */
    public function destroy(Meeting $meeting, MeetingMaterial $material)
    {
        try {
            DB::beginTransaction();

            // Hapus file video jika ada
            if ($material->type === 'video' && Storage::disk('public')->exists($material->content)) {
                Storage::disk('public')->delete($material->content);
            }

            $material->delete();

            DB::commit();

            return redirect()->route('meetings.show', $meeting->id)->with('success', 'Materi berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()->with('error', 'Terjadi kesalahan saat menghapus materi.');
        }
    }

    /**
     * Mengalirkan file video materi langsung dari storage public.
     */
    public function stream(Meeting $meeting, MeetingMaterial $material)
    {
        abort_unless($material->type === 'video', 404);

        $disk = Storage::disk('public');

        if (!$disk->exists($material->content)) {
            abort(404, 'Video materi tidak ditemukan.');
        }

        $fileName = basename($material->content);

        return $disk->response(
            $material->content,
            $fileName,
            [
                'Content-Disposition' => 'inline; filename="' . $fileName . '"',
                'Accept-Ranges' => 'bytes',
            ]
        );
    }
}

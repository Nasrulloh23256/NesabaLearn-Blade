<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Model untuk menyimpan materi pendukung yang terkait dengan meeting.
 */
class MeetingMaterial extends Model
{
    /** @use HasFactory<\Database\Factories\MeetingMaterialFactory> */
    use HasFactory;

    /**
     * Atribut yang dapat diisi secara mass assignment.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'meeting_id',
        'type',
        'name',
        'content',
    ];

    /**
     * Relasi ke meeting pemilik materi ini.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function meeting()
    {
        return $this->belongsTo(Meeting::class);
    }
}

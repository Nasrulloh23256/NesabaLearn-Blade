<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;

/**
 * Entitas pengguna aplikasi lengkap dengan relasi ke absensi, kuis, dan tugas.
 */
class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Direktori default penyimpanan foto profil pada disk publik.
     */
    const PHOTO_PATH = 'users/photo';

    /**
     * Atribut yang dapat diisi secara mass assignment.
     *
     * @var list<string>
     */
    protected $fillable = [
        'photo',
        'name',
        'email',
        'password',
        'role',
    ];

    /**
     * Atribut yang disembunyikan saat serialisasi.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Daftar konversi atribut ke tipe tertentu.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Relasi ke data absensi yang dimiliki pengguna.
     */
    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    /**
     * Relasi ke percobaan kuis yang pernah dikerjakan pengguna.
     */
    public function quizAttempts()
    {
        return $this->hasMany(QuizAttempt::class);
    }

    /**
     * Relasi ke tugas meeting yang dikumpulkan pengguna.
     */
    public function meetingAssignments()
    {
        return $this->hasMany(MeetingAssignment::class);
    }

    /**
     * Menghasilkan URL foto profil dengan fallback salinan otomatis ke public/storage.
     */
    public function getPhotoUrlAttribute(): string
    {
        if ($this->photo && Storage::disk('public')->exists($this->photo)) {
            $mirroredPath = public_path('storage/' . $this->photo);

            if (!File::exists($mirroredPath)) {
                try {
                    File::ensureDirectoryExists(dirname($mirroredPath));
                    File::copy(
                        Storage::disk('public')->path($this->photo),
                        $mirroredPath
                    );
                } catch (\Throwable $th) {
                    report($th);
                }
            }

            return asset('storage/' . $this->photo);
        }

        return asset('assets/images/placeholder/default-avatar.png');
    }
}


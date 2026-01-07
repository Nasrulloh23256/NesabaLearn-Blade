<?php

namespace App\Http\Controllers;

use App\Models\Meeting;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

/**
 * Mengelola halaman dashboard utama untuk admin/pengguna.
 * Di dalam controller ini kita menghitung statistik ringkas
 * serta menyiapkan data tren pertumbuhan selama enam bulan terakhir.
 */
class HomeController extends Controller
{
    /**
     * Menerapkan middleware agar seluruh aksi hanya dapat diakses
     * oleh pengguna yang sudah melakukan autentikasi.
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Menampilkan dashboard aplikasi beserta data statistik singkat.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        // Hitung total akun pengguna yang terdaftar.
        $totalUsers = User::count();

        // Hitung total meeting yang berlangsung pada bulan berjalan.
        $totalMeetingsThisMonth = Meeting::whereMonth('start_time', Carbon::now()->month)
            ->whereYear('start_time', Carbon::now()->year)
            ->count();

        // Inisialisasi struktur label dan dataset untuk grafik tren.
        $labels = [];
        $usersTrend = [];
        $meetingsTrend = [];

        // Ambil daftar enam bulan terakhir dimulai dari yang paling lama.
        $months = collect(range(5, 0))->map(function ($i) {
            return Carbon::now()->subMonths($i)->startOfMonth();
        });

        // Ambil data penambahan pengguna per bulan selama periode tersebut.
        $usersCounts = User::where('created_at', '>=', $months->first()->copy()->startOfMonth())
            ->selectRaw('YEAR(created_at) as year, MONTH(created_at) as month, COUNT(*) as total')
            ->groupBy('year', 'month')
            ->get()
            ->mapWithKeys(function ($row) {
                return [sprintf('%04d-%02d', $row->year, $row->month) => (int) $row->total];
            });

        $meetingsCounts = Meeting::where('start_time', '>=', $months->first()->copy()->startOfMonth())
            ->selectRaw('YEAR(start_time) as year, MONTH(start_time) as month, COUNT(*) as total')
            ->groupBy('year', 'month')
            ->get()
            ->mapWithKeys(function ($row) {
                return [sprintf('%04d-%02d', $row->year, $row->month) => (int) $row->total];
            });

        // Susun label dan nilai dataset dalam urutan kronologis.
        foreach ($months as $month) {
            $key = $month->format('Y-m');
            $labels[] = $month->format('M Y');
            $usersTrend[] = $usersCounts[$key] ?? 0;
            $meetingsTrend[] = $meetingsCounts[$key] ?? 0;
        }

        // Kirim seluruh statistik yang dibutuhkan ke tampilan dashboard.
        return view('apps.dashboard.index', [
            'totalUsers' => $totalUsers,
            'totalMeetingsThisMonth' => $totalMeetingsThisMonth,
            'growthLabels' => $labels,
            'usersTrend' => $usersTrend,
            'meetingsTrend' => $meetingsTrend,
        ]);
    }
}


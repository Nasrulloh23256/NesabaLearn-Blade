{{-- Halaman dashboard menampilkan statistik singkat dan grafik tren. --}}
@extends('layouts.app')

@section('content')
    <div class="px-4 sm:px-6 lg:px-8 py-8 w-full max-w-9xl mx-auto">
        <x-app.breadcrumb :pages="[['name' => 'Dashboard']]" />

        {{-- Header halaman dengan judul dan sapaan singkat. --}}
        <div class="sm:flex sm:justify-between sm:items-center mb-8">
            {{-- left: title --}}
            <div class="mb-4 sm:mb-0">
                <h1 class="text-2xl md:text-3xl font-bold text-[var(--color-primary-dark)] mb-2">Dashboard</h1>
                <p class="text-sm text-slate-500">Selamat datang di sistem pembelajaran.</p>
            </div>
        </div>

        {{-- Deretan kartu ringkasan metrik utama. --}}
        <div class="grid grid-cols-12 gap-6">
            {{-- total users --}}
            <div class="col-span-12 sm:col-span-6">
                <div class="flex flex-col bg-white shadow-sm rounded-2xl border border-slate-200 p-5">
                    <div class="grow mb-1">
                        <div class="flex justify-between items-center">
                            <div class="self-center">
                                <div class="flex items-center">
                                    <div class="mr-2">
                                        <div class="text-3xl font-bold text-slate-800">{{ $totalUsers }}</div>
                                    </div>
                                </div>
                                <div class="text-sm text-slate-500 mt-2">Total Pengguna</div>
                            </div>
                            <div class="shrink-0 w-10 h-10 rounded-full bg-[var(--color-primary)] bg-opacity-25 flex items-center justify-center">
                                <svg class="w-5 h-5 text-[var(--color-primary)]" viewBox="0 0 20 20" fill="currentColor">
                                    <path d="M10 9a3 3 0 100-6 3 3 0 000 6zM6 8a2 2 0 11-4 0 2 2 0 014 0zM1.49 15.326a.78.78 0 01-.358-.442 3 3 0 014.308-3.516 6.484 6.484 0 00-1.905 3.959c-.023.222-.014.442.025.654a4.97 4.97 0 01-2.07-.655zM16.44 15.98a4.97 4.97 0 002.07-.654.78.78 0 00.357-.442 3 3 0 00-4.308-3.517 6.484 6.484 0 011.907 3.96 2.32 2.32 0 01-.026.654zM18 8a2 2 0 11-4 0 2 2 0 014 0zM5.304 16.19a.844.844 0 01-.277-.71 5 5 0 019.947 0 .843.843 0 01-.277.71A6.975 6.975 0 0110 18a6.974 6.974 0 01-4.696-1.81z" />
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- total meetings this month --}}
            <div class="col-span-12 sm:col-span-6">
                <div class="flex flex-col bg-white shadow-sm rounded-2xl border border-slate-200 p-5">
                    <div class="grow mb-1">
                        <div class="flex justify-between items-center">
                            <div class="self-center">
                                <div class="flex items-center">
                                    <div class="mr-2">
                                        <div class="text-3xl font-bold text-slate-800">{{ $totalMeetingsThisMonth }}</div>
                                    </div>
                                </div>
                                <div class="text-sm text-slate-500 mt-2">Total Meeting Bulan Ini</div>
                            </div>
                            <div class="shrink-0 w-10 h-10 rounded-full bg-[var(--color-primary)] bg-opacity-25 flex items-center justify-center">
                                <svg class="w-5 h-5 text-[var(--color-primary)]" viewBox="0 0 20 20" fill="currentColor">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Grafik tren pertumbuhan pengguna dan meeting. --}}
        <div class="mt-8 bg-white shadow-sm rounded-2xl border border-slate-200 p-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                <div>
                    <h2 class="text-lg font-semibold text-[var(--color-primary-dark)]">Tren Pertumbuhan</h2>
                    <p class="text-sm text-slate-500">Perbandingan penambahan pengguna dan meeting selama 6 bulan terakhir.</p>
                </div>
                <div class="flex items-center gap-4 text-xs text-slate-500">
                    <span class="inline-flex items-center gap-1"><span class="h-2.5 w-2.5 rounded-full" style="background-color:#1A3D63;"></span> Pengguna</span>
                    <span class="inline-flex items-center gap-1"><span class="h-2.5 w-2.5 rounded-full" style="background-color:#47D3FF;"></span> Meeting</span>
                </div>
            </div>
            <div class="relative">
                <canvas id="growthTrendChart" class="w-full" height="280"></canvas>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    @once
        <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    @endonce
    <script>
        const growthCtx = document.getElementById('growthTrendChart');

        if (growthCtx && typeof Chart !== 'undefined') {
            // Konfigurasi chart.js untuk menampilkan perbandingan pengguna vs meeting.
            new Chart(growthCtx, {
                type: 'line',
                data: {
                    labels: @json($growthLabels),
                    datasets: [
                        {
                            label: 'Pengguna',
                            data: @json($usersTrend),
                            tension: 0.4,
                            borderColor: '#1A3D63',
                            backgroundColor: 'rgba(26, 61, 99, 0.12)',
                            fill: true,
                            pointRadius: 4,
                            pointBackgroundColor: '#1A3D63',
                            pointBorderWidth: 2,
                        },
                        {
                            label: 'Meeting',
                            data: @json($meetingsTrend),
                            tension: 0.4,
                            borderColor: '#47D3FF',
                            backgroundColor: 'rgba(71, 211, 255, 0.12)',
                            fill: true,
                            pointRadius: 4,
                            pointBackgroundColor: '#47D3FF',
                            pointBorderWidth: 2,
                        },
                    ],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: (context) => `${context.dataset.label}: ${context.parsed.y}`,
                            },
                        },
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { precision: 0 },
                            grid: { color: 'rgba(148, 163, 184, 0.15)' },
                        },
                        x: {
                            grid: { display: false },
                        },
                    },
                },
            });
        }
    </script>
@endpush

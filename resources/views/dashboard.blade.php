<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard Kehadiran &middot; {{ $periode }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Kartu statistik --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="bg-white shadow-sm sm:rounded-lg p-5">
                    <p class="text-sm text-gray-500">Total Kelas</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $totalKelas }}</p>
                </div>
                <div class="bg-white shadow-sm sm:rounded-lg p-5">
                    <p class="text-sm text-gray-500">Total Siswa</p>
                    <p class="text-3xl font-bold text-gray-800">{{ $totalSiswa }}</p>
                </div>
                <div class="bg-white shadow-sm sm:rounded-lg p-5">
                    <p class="text-sm text-gray-500">Hadir Hari Ini</p>
                    <p class="text-3xl font-bold text-green-600">
                        {{ $hadirHariIni }}
                        <span class="text-base font-normal text-gray-500">/ {{ $tercatatHariIni }} tercatat</span>
                    </p>
                </div>
                <div class="bg-white shadow-sm sm:rounded-lg p-5">
                    <p class="text-sm text-gray-500">% Hadir Bulan Ini</p>
                    <p class="text-3xl font-bold text-blue-600">{{ $persenHadir }}%</p>
                </div>
            </div>

            {{-- Grafik baris 1 --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white shadow-sm sm:rounded-lg p-5">
                    <h3 class="font-semibold text-gray-800 mb-3">Status Kehadiran Bulan Ini</h3>
                    @if ($totalBulanIni > 0)
                        <div class="relative h-64">
                            <canvas id="chartStatus"></canvas>
                        </div>
                    @else
                        <p class="text-gray-500 text-sm">Belum ada data kehadiran bulan ini.</p>
                    @endif
                </div>

                <div class="bg-white shadow-sm sm:rounded-lg p-5">
                    <h3 class="font-semibold text-gray-800 mb-3">Siswa Hadir, 7 Hari Terakhir</h3>
                    <div class="relative h-64">
                        <canvas id="chartTren"></canvas>
                    </div>
                </div>
            </div>

            {{-- Grafik baris 2 --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white shadow-sm sm:rounded-lg p-5">
                    <h3 class="font-semibold text-gray-800 mb-3">Persentase Hadir per Kelas (Bulan Ini)</h3>
                    @if (count($labelKelas) > 0)
                        <div class="relative h-64">
                            <canvas id="chartKelas"></canvas>
                        </div>
                    @else
                        <p class="text-gray-500 text-sm">Belum ada kelas.</p>
                    @endif
                </div>

                {{-- Inovasi: siswa perlu perhatian --}}
                <div class="bg-white shadow-sm sm:rounded-lg p-5">
                    <h3 class="font-semibold text-gray-800 mb-3">Siswa Perlu Perhatian (Alpa Terbanyak)</h3>
                    @if ($sering->isEmpty())
                        <p class="text-gray-500 text-sm">Tidak ada siswa yang alpa bulan ini.</p>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full text-left text-sm">
                                <thead class="bg-gray-100">
                                    <tr>
                                        <th class="px-3 py-2">Nama</th>
                                        <th class="px-3 py-2">Kelas</th>
                                        <th class="px-3 py-2 text-center">Alpa</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($sering as $s)
                                        <tr class="border-t">
                                            <td class="px-3 py-2">{{ $s->nama }}</td>
                                            <td class="px-3 py-2">{{ $s->kelas->nama_kelas ?? '-' }}</td>
                                            <td class="px-3 py-2 text-center">
                                                <span class="px-2 py-1 rounded bg-red-100 text-red-800">
                                                    {{ $s->total_alpa }}x
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>

    {{-- Chart.js dari CDN --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
    <script>
        // 1) Donat: status kehadiran
        const elStatus = document.getElementById('chartStatus');
        if (elStatus) {
            new Chart(elStatus, {
                type: 'doughnut',
                data: {
                    labels: ['Hadir', 'Izin', 'Sakit', 'Alpa'],
                    datasets: [{
                        data: @json($dataStatus),
                        backgroundColor: ['#22c55e', '#3b82f6', '#eab308', '#ef4444'],
                    }]
                },
                options: { responsive: true, maintainAspectRatio: false }
            });
        }

        // 2) Garis: tren hadir 7 hari
        new Chart(document.getElementById('chartTren'), {
            type: 'line',
            data: {
                labels: @json($labelTren),
                datasets: [{
                    label: 'Siswa hadir',
                    data: @json($dataTren),
                    borderColor: '#22c55e',
                    backgroundColor: 'rgba(34,197,94,0.15)',
                    fill: true,
                    tension: 0.3,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
            }
        });

        // 3) Batang: persen hadir per kelas
        const elKelas = document.getElementById('chartKelas');
        if (elKelas) {
            new Chart(elKelas, {
                type: 'bar',
                data: {
                    labels: @json($labelKelas),
                    datasets: [{
                        label: '% Hadir',
                        data: @json($dataKelas),
                        backgroundColor: '#3b82f6',
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: { y: { beginAtZero: true, max: 100 } }
                }
            });
        }
    </script>
</x-app-layout>
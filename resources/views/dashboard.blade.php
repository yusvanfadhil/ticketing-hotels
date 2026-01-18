<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard Admin') }}
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl shadow-lg p-6 transform hover:scale-105 transition duration-300">
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm text-white font-medium">Kamar Terpopuler</h3>
                        <svg class="w-6 h-6 text-blue-100" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                        </svg>
                    </div>
                    @if($popularRoom)
                        <p class="text-2xl font-bold text-white mt-4">
                            {{ $popularRoom['room_number'] }}
                            <span class="text-sm text-blue-100">({{ $popularRoom['count'] }}x reservasi)</span>
                        </p>
                    @else
                        <p class="text-white mt-4">Belum ada data reservasi.</p>
                    @endif
                </div>

                <div class="bg-gradient-to-r from-emerald-500 to-emerald-600 rounded-xl shadow-lg p-6 transform hover:scale-105 transition duration-300">
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm text-white font-medium">Reservasi Aktif</h3>
                        <svg class="w-6 h-6 text-emerald-100" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <p class="text-2xl font-bold text-white mt-4">
                        {{ $activeReservations }}
                    </p>
                </div>

                <div class="bg-gradient-to-r from-indigo-500 to-indigo-600 rounded-xl shadow-lg p-6 transform hover:scale-105 transition duration-300">
                    <div class="flex items-center justify-between">
                        <h3 class="text-sm text-white font-medium">Total Pendapatan Bulan Ini</h3>
                        <svg class="w-6 h-6 text-indigo-100" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <p class="text-2xl font-bold text-white mt-4">
                        Rp {{ number_format($totalIncome, 0, ',', '.') }}
                    </p>
                </div>
            </div>


            <div class="bg-white rounded-xl shadow-lg p-6 mt-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-800">Grafik Kamar Terpopuler</h3>
                   
                </div>
                <canvas id="roomChart" height="100"></canvas>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('roomChart').getContext('2d');
        const roomChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: {!! json_encode($topRooms->pluck('room_number')) !!},
                datasets: [{
                    label: 'Total Reservasi',
                    data: {!! json_encode($topRooms->pluck('count')) !!},
                    backgroundColor: ['#3b82f6', '#10b981', '#f59e0b'],
                    borderRadius: 5,
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false },
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        });
    </script>
</x-app-layout>

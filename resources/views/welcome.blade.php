<x-app-layout>
    <div class="max-w-7xl mx-auto px-6 py-10">
        <div class="relative">
    <!-- IMAGE -->
  <img src="{{ asset('storage/images/Banner.jpg') }}">


    <!-- OVERLAY -->
    <div class="absolute inset-0 bg-black opacity-50 rounded-2xl z-20"></div>

    <!-- TEXT -->
    <div class="absolute inset-0 flex items-center justify-center z-30">
        <h1 class="text-white text-4xl font-bold text-center">
            🌴 Selamat Datang di Hotel Kami 🌴
        </h1>
    </div>
</div>


        <div class="bg-white p-3 rounded-2xl shadow-lg mb-4">
            <button id="filterToggle" class="w-full text-left flex items-center justify-between mb-4 hover:text-blue-500 transition-colors duration-300">
                <span class="text-lg font-semibold flex items-center gap-2">
                    <i class="fas fa-sliders-h text-blue-500"></i>
                    Filter
                </span>
                <i class="fas fa-chevron-down transition-transform duration-300"></i>
            </button>

            <form method="GET" action="{{ route('home.index') }}" id="filterForm" class="hidden">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div class="space-y-2">
                        <label class="block text-sm font-medium text-gray-700 flex items-center gap-2">
                            <i class="fas fa-tags text-blue-500"></i>
                            Rentang Harga
                        </label>
                        <div class="flex items-center gap-2">
                            <input type="number" name="min_price" placeholder="Min Rp"
                                class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                value="{{ request('min_price') }}">
                            <span class="text-gray-500">-</span>
                            <input type="number" name="max_price" placeholder="Max Rp"
                                class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                value="{{ request('max_price') }}">
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="block text-sm font-medium text-gray-700 flex items-center gap-2">
                            <i class="fas fa-sort text-blue-500"></i>
                            Urutkan
                        </label>
                        <select name="sort" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="">Pilih Pengurutan</option>
                            <option value="asc" {{ request('sort') === 'asc' ? 'selected' : '' }}>Harga Terendah</option>
                            <option value="desc" {{ request('sort') === 'desc' ? 'selected' : '' }}>Harga Tertinggi</option>
                        </select>
                    </div>

                    <div class="space-y-2">
                        <label class="block text-sm font-medium text-gray-700 flex items-center gap-2">
                            <i class="fas fa-bed text-blue-500"></i>
                            Tipe Kamar
                        </label>
                        <select name="type_room" class="w-full border-gray-300 rounded-lg shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="">Semua Tipe</option>
                            <option value="Reguler" {{ request('type_room') == 'Reguler' ? 'selected' : '' }}>Reguler</option>
                            <option value="Deluxe" {{ request('type_room') == 'Deluxe' ? 'selected' : '' }}>Deluxe</option>
                            <option value="Suite" {{ request('type_room') == 'Suite' ? 'selected' : '' }}>Suite</option>
                        </select>
                    </div>

                    <div class="flex items-end">
                        <button type="submit" class="w-full filter-pesan-button hover:bg-blue-600 transition-colors duration-300 rounded-lg border-2 border-blue-500 hover:border-blue-600 px-4 py-2 flex items-center justify-center gap-2">
                            <i class="fas fa-filter"></i>
                            <span>Terapkan Filter</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>

        <div class="grid grid-cols-2 gap-6">
            @forelse ($rooms->get() as $room)
                <div class="border rounded-2xl overflow-hidden shadow-sm flex gap-6 p-4 bg-white">
@if ($room->images->isNotEmpty())
    <img src="{{ asset('storage/' . $room->images->first()->image_path) }}"
         class="w-1/3 rounded-xl object-cover h-48">
@else
    <img src="{{ asset('images/no-image.png') }}"
         class="w-1/3 rounded-xl object-cover h-48">
@endif
                    <div class="flex flex-col justify-between w-2/3">
                        <div>
                            <h2 class="text-xl font-semibold mb-1">Kamar {{ $room->room_number }} - {{ $room->typeRoom->name }}</h2>
                            <p class="text-gray-600 mb-2">Fasilitas: {{ $room->typeRoom->facilitie }}</p>
                            <p class="text-lg font-bold" style="color: #2980B9">Harga: Rp {{ number_format($room->price_night, 0, ',', '.') }} / Night</p>
                            <p class="mt-1">
                                Status:
                                <span
                                    class="
                                    font-semibold
                                    {{ $room->status === \App\Models\Room::STATUS_AVAILABLE
                                        ? 'text-green-600'
                                        : ($room->status === \App\Models\Room::STATUS_UNAVAILABLE
                                            ? 'text-red-600'
                                            : ($room->status === \App\Models\Room::STATUS_CLEANING
                                                ? 'text-yellow-500'
                                                : ($room->status === \App\Models\Room::STATUS_MAINTENANCE
                                                    ? 'text-orange-500'
                                                    : 'text-gray-500'))) }}">
                                    {{ \App\Models\Room::getStatusLabel()[$room->status] }}
                                </span>
                            </p>
                        </div>
                        <div class="flex gap-3 mt-4">
                            <a href="{{ route('home.show', $room->id) }}" class="px-4 py-2 border rounded-lg">Detail</a>
                            @if ($room->status === \App\Models\Room::STATUS_AVAILABLE)
                            <a href="{{ route('reservation.room', $room->id) }}" class="filter-pesan-button border transition-colors duration-300 rounded-lg px-4 py-2">Pesan</a>
                        @else
                            <button disabled class="filter-pesan-button opacity-50 cursor-not-allowed">Tidak Tersedia</button>
                        @endif
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-gray-500 ">Tidak ada kamar yang tersedia.</p>
            @endforelse
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const filterToggle = document.getElementById('filterToggle');
            const filterForm = document.getElementById('filterForm');

            filterToggle.addEventListener('click', function() {
                filterForm.classList.toggle('hidden');
                filterToggle.classList.toggle('text-blue-500');
                filterToggle.querySelector('i').classList.toggle('rotate-180');
            });
        });
    </script>
</x-app-layout>

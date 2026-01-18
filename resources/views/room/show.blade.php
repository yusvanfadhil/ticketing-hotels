<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Room Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 bg-white border-b border-gray-200">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="bg-gray-50 p-6 rounded-lg shadow-sm">
                            <h3 class="text-2xl font-semibold text-gray-700 mb-4">{{ __('Room Number') }}</h3>
                            <p class="text-lg text-gray-600">{{ $room->room_number }}</p>
                        </div>

                        <div class="bg-gray-50 p-6 rounded-lg shadow-sm">
                            <h3 class="text-2xl font-semibold text-gray-700 mb-4">{{ __('Type of Room') }}</h3>
                            <p class="text-lg text-gray-600">{{ $room->typeRoom->name }}</p>
                        </div>

                        <div class="bg-gray-50 p-6 rounded-lg shadow-sm">
                            <h3 class="text-2xl font-semibold text-gray-700 mb-4">{{ __('Price / Night') }}</h3>
                            <p class="text-lg text-gray-600">{{ __('IDR') }}  {{ number_format($room->price_night, 2, ',', '.') }} </p>
                        </div>

                        <div class="bg-gray-50 p-6 rounded-lg shadow-sm">
                            <h3 class="text-2xl font-semibold text-gray-700 mb-4">{{ __('Status') }}</h3>
                            <p class="text-lg text-gray-600">{{ App\Models\Room::getStatusLabel()[$room->status] }}</p>
                        </div>

                        <div class="bg-gray-50 p-6 rounded-lg shadow-sm md:col-span-2">
                            <h3 class="text-2xl font-semibold text-gray-700 mb-4">{{ __('Description') }}</h3>
                            <p class="text-lg text-gray-600">{{ $room->description ?? __('No description available.') }}</p>
                        </div>
                    </div>

                    <div class="mt-8">
                        <h3 class="text-2xl font-semibold text-gray-700 mb-4">{{ __('Room Images') }}</h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                            @foreach ($room->images as $image)
                                <div class="relative group">
                                    <img src="{{ asset('storage/' . $image->image_path) }}"
                                         alt="Room Image"
                                         class="w-full h-64 object-cover rounded-lg shadow-md cursor-pointer transition-all duration-300 transform hover:scale-105 hover:shadow-lg">
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div id="imageModal" class="fixed inset-0 bg-black bg-opacity-75 flex justify-center items-center hidden z-50">
                        <div class="relative max-w-4xl w-full mx-4">
                            <button id="closeModal" class="absolute -top-12 right-0 p-2 text-white hover:text-gray-300 transition-colors duration-200">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                            <img id="modalImage" src="" alt="Zoomed Image" class="w-full h-auto rounded-lg shadow-xl">
                        </div>
                    </div>

                    <div class="mt-8 flex justify-end">
                        <a href="{{ route('room.index') }}"
                           class="inline-flex items-center px-6 py-3 bg-blue-500 text-white rounded-lg hover:bg-blue-600 transition-colors duration-300 text-lg">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                            </svg>
                            {{ __('Back to Rooms List') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.querySelectorAll('.cursor-pointer').forEach(image => {
            image.addEventListener('click', function() {
                const imageUrl = this.getAttribute('data-image');
                const modal = document.getElementById('imageModal');
                const modalImage = document.getElementById('modalImage');
                modalImage.src = imageUrl;
                modal.classList.remove('hidden');
            });
        });

        document.getElementById('closeModal').addEventListener('click', function() {
            document.getElementById('imageModal').classList.add('hidden');
        });
    </script>
</x-app-layout>

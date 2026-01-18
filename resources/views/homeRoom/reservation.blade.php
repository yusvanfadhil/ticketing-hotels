<x-app-layout>
    <div class="max-w-6xl mx-auto px-4 py-12">
        <div class="bg-white shadow-2xl rounded-3xl overflow-hidden flex flex-col transform hover:scale-[1.01] transition duration-300">
            <div class="p-8 bg-gradient-to-br from-white to-gray-50">
                @if ($rooms->images->count() > 0)
                    <img src="{{ $rooms->images->isNotEmpty() ? asset('storage/' . $rooms->images->first()->image_path) : asset('default-image.jpg') }}"
                        alt="Room Image" class="w-full h-auto max-h-[400px] object-cover rounded-2xl shadow-xl hover:shadow-2xl transition mb-8">
                @else
                    <div class="w-full h-64 bg-gradient-to-br from-gray-200 to-gray-300 rounded-2xl flex items-center justify-center shadow-xl mb-8">
                        <span class="text-gray-500">No Image</span>
                    </div>
                @endif

                <h1 class="text-4xl font-bold text-gray-800 mb-2">Room {{ $rooms->room_number }}</h1>
                <p class="text-gray-600 text-sm mb-4">Type: {{ optional($rooms->typeRoom)->name ?? 'N/A' }}</p>

                <p class="text-2xl font-bold text-orange-500 mb-6">
                    Rp {{ number_format($rooms->price_night, 0, ',', '.') }} / night
                </p>

                <div class="mb-8">
                    <h3 class="text-lg font-semibold text-gray-700 mb-4">Facilities:</h3>
                    @if ($rooms->typeRoom && $rooms->typeRoom->facilitie)
                        <ul class="grid grid-cols-2 md:grid-cols-3 gap-3 text-gray-600">
                            @foreach (explode(',', $rooms->typeRoom->facilitie) as $facility)
                                <li class="flex items-center space-x-2 bg-white p-3 rounded-xl shadow-sm hover:shadow-md transition">
                                    <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor"
                                        stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                    </svg>
                                    <span>{{ trim($facility) }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="text-gray-500">No Facilities Available</p>
                    @endif
                </div>

                <form id="reservation-form" class="space-y-6">
                    @csrf
                    <input type="hidden" name="room_id" value="{{ $rooms->id }}">
                    <input type="hidden" id="total_price" name="total_price" value="">

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Full Name</label>
                            <input type="text" id="name" name="name" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition shadow-sm hover:shadow-md">
                        </div>

                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Email</label>
                            <input type="email" id="email" name="email" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition shadow-sm hover:shadow-md">
                        </div>
                    </div>

                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Phone Number</label>
                        <input type="text" id="phone" name="phone" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Check-in</label>
                            <input type="date" id="check_in" name="check_in" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
                        </div>
                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Check-out</label>
                            <input type="date" id="check_out" name="check_out" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
                        </div>
                    </div>

                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Guest Count</label>
                        <input type="number" id="guest_count" name="guest_count" min="1" required
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent transition">
                    </div>

                    <div>
                        <label class="block text-gray-700 font-medium mb-2">Total Price</label>
                        <input type="text" id="total_price_display"
                            class="w-full px-4 py-3 border border-gray-300 rounded-lg bg-gray-50 font-semibold" disabled>
                    </div>

                    <div class="flex flex-col md:flex-row gap-4 mt-8">
                        <a href="{{ route('home.index') }}"
                           class="w-full text-center bg-gray-100 text-gray-800 py-3 rounded-xl hover:bg-gray-200 transition font-medium shadow-sm hover:shadow-md">
                            Return
                        </a>

                        <button type="button" id="pay-button"
                            class="w-full bg-gradient-to-r from-blue-600 to-blue-700 text-white py-3 rounded-xl hover:from-blue-700 hover:to-blue-800 transition font-medium shadow-sm hover:shadow-md">
                            Confirm Reservation
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}">
    </script>

    <script>
        document.getElementById('check_in').addEventListener('change', calculateTotal);
        document.getElementById('check_out').addEventListener('change', calculateTotal);
        document.getElementById('guest_count').addEventListener('input', calculateTotal);

        function calculateTotal() {
            let checkInDate = new Date(document.getElementById('check_in').value);
            let checkOutDate = new Date(document.getElementById('check_out').value);
            let pricePerNight = {{ $rooms->price_night }};

            if (checkInDate && checkOutDate && checkOutDate > checkInDate) {
                let totalDays = Math.ceil((checkOutDate - checkInDate) / (1000 * 60 * 60 * 24));
                let totalPrice = totalDays * pricePerNight;

                document.getElementById('total_price').value = totalPrice;
                document.getElementById('total_price_display').value = 'Rp ' + totalPrice.toLocaleString('id-ID');
            }
        }

        document.getElementById('pay-button').addEventListener('click', function(e) {
            e.preventDefault();

            let formData = new FormData(document.getElementById('reservation-form'));

            fetch("{{ route('reservation.store') }}", {
                    method: "POST",
                    body: formData,
                    headers: {
                        "X-CSRF-TOKEN": document.querySelector('input[name="_token"]').value
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.error) {
                        alert(data.error);
                    } else if (data.snap_token) {
                        snap.pay(data.snap_token, {
                            onSuccess: function(result) {
                                alert("Payment Success!");
                                window.location.href = "{{ route('home.index') }}";
                            },
                            onPending: function(result) {
                                alert("Waiting for payment...");
                            },
                            onError: function(result) {
                                alert("Payment Failed!");
                            }
                        });
                    } else {
                        alert("Failed to get Snap Token!");
                    }
                })
                .catch(error => console.error("Error:", error));
        });
    </script>

</x-app-layout>

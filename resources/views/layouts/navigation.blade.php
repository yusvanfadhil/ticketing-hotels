<nav class="main-header navbar navbar-expand navbar-light" style="background: linear-gradient(135deg, #E9A319 0%, #F5B041 100%); box-shadow: 0 2px 10px rgba(0, 0, 0, 0.15);">

    <ul class="navbar-nav">
        @auth
            @if (Auth::user()->role === 'admin')
                <li class="nav-item">
                    <a class="nav-link text-white hover:text-gray-200 transition duration-300" data-widget="pushmenu" href="#" role="button">
                        <i class="fas fa-bars"></i>
                    </a>
                </li>
            @else
                <li class="nav-item">
                    <a href="{{ route('home.index') }}" class="nav-link hover:opacity-90 transition duration-300">
                        <img src="{{ asset('storage/images/Logo.png') }}" alt="Logo" class="h-8">
                    </a>
                </li>
                <li class="nav-item flex-grow-1">
                    <div class="flex justify-center">
                        <form method="GET" action="{{ route('home.index') }}" class="relative w-full">
                            <input type="text" name="type_room" value="{{ request('type_room') }}"
                                class="form-input px-8 py-2.5 rounded-full w-full bg-white text-gray-800 shadow-lg border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-400 focus:outline-none transition-all duration-300 ease-in-out hover:shadow-xl"
                                placeholder="Search...">
                            <i class="fas fa-search absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 transition-all duration-300 ease-in-out"></i>
                        </form>
                    </div>
                </li>
            @endif
        @endauth

        @guest
            <li class="nav-item">
                <a href="{{ route('home.index') }}" class="nav-link">
                    <img src="{{ asset('storage/images/Logo.png') }}" alt="Logo" class="h-8">
                </a>
            </li>
            <li class="nav-item flex-grow-1">
                <div class="flex justify-center">
                    <form method="GET" action="{{ route('home.index') }}" class="relative w-3/4">
                        <input type="text" name="type_room" value="{{ request('type_room') }}"
                            class="form-input px-8 py-2 rounded-full w-full bg-white text-gray-800 shadow-md border border-gray-300 focus:border-blue-500 focus:ring-2 focus:ring-blue-400 focus:outline-none transition-all duration-300 ease-in-out"
                            placeholder="Search...">
                        <i
                            class="fas fa-search absolute right-3 top-1/2 transform -translate-y-1/2 text-gray-500 transition-all duration-300 ease-in-out"></i>
                    </form>
                </div>
            </li>
        @endguest
    </ul>

    <ul class="navbar-nav ml-auto">
        @auth
            <li class="relative" x-data="{ open: false }">
                <a @click="open = !open" href="#"
                    class="flex items-center text-white hover:text-gray-200 transition duration-200 ease-in-out">
                    <i class="far fa-user text-lg"></i>
                    <span class="ml-2 hidden md:inline">{{ Auth::user()->name }}</span>
                    <i class="fas fa-caret-down ml-2 text-sm"></i>
                </a>

                <div x-show="open" @click.away="open = false"
                    x-transition:enter="transition ease-out duration-200 transform opacity-0 scale-95"
                    x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                    x-transition:leave="transition ease-in duration-150 transform opacity-100 scale-100"
                    x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
                    class="absolute right-0 mt-2 w-56 bg-white shadow-xl rounded-lg overflow-hidden border border-gray-100 z-50">

                    <div class="px-4 py-3 border-b">
                        <a href="{{ route('profile.edit') }}"
                            class="block px-4 py-2 text-gray-700 hover:bg-gray-100 transition duration-200">
                            <i class="fas fa-user mr-2"></i> Profile
                        </a>
                    </div>

                    @if (Auth::user()->role !== 'admin')
                        <div class="px-4 py-3 border-b">
                            <a href="{{ route('reservations.user') }}"
                                class="block px-4 py-2 text-gray-700 hover:bg-gray-100 transition duration-200">
                                <i class="fas fa-calendar-alt mr-2"></i> Reservations
                            </a>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <button type="submit" class="w-full text-left px-4 py-2 text-red-600 hover:bg-gray-100 transition duration-200">
                            <i class="fas fa-sign-out-alt mr-2"></i> Logout
                        </button>
                    </form>
                </div>
            </li>
        @endauth

        @guest
            <li class="relative" x-data="{ open: false }">
                <a @click="open = !open" href="#"
                    class="flex items-center text-white hover:text-gray-200 transition duration-200 ease-in-out">
                    <i class="fas fa-user text-lg"></i>
                    <span class="ml-2">Account</span>
                    <i class="fas fa-caret-down ml-2 text-sm"></i>
                </a>

                <div x-show="open" @click.away="open = false"
                    x-transition:enter="transition ease-out duration-200 transform opacity-0 scale-95"
                    x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100"
                    x-transition:leave="transition ease-in duration-150 transform opacity-100 scale-100"
                    x-transition:leave-start="opacity-100 scale-100" x-transition:leave-end="opacity-0 scale-95"
                    class="absolute right-0 mt-2 w-48 bg-white shadow-lg rounded-lg overflow-hidden border z-50">

                    <a href="{{ route('login') }}"
                        class="block px-4 py-2 text-gray-700 hover:bg-gray-100 transition duration-200">
                        <i class="fas fa-sign-in-alt mr-2"></i> Login
                    </a>

                    <a href="{{ route('register') }}"
                        class="block px-4 py-2 text-gray-700 hover:bg-gray-100 transition duration-200">
                        <i class="fas fa-user-plus mr-2"></i> Register
                    </a>
                </div>
            </li>
        @endguest
    </ul>
</nav>

<x-app-layout>
    <!-- Navbar -->
    <nav class="bg-white/80 dark:bg-gray-900/80 backdrop-blur-md border-b border-gray-200 dark:border-gray-700 shadow-md">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Brand -->
                <h1 class="text-2xl font-extrabold bg-gradient-to-r from-fuchsia-500 via-purple-600 to-blue-500 bg-clip-text text-transparent">
                    🌸 Dini Dashboard
                </h1>

                <!-- Menu -->
                <div class="flex items-center gap-6">
                    <a href="{{ url('/dashboard') }}" class="text-gray-700 dark:text-gray-200 font-semibold hover:text-purple-500 transition">Dashboard</a>
                    <a href="#" class="text-gray-700 dark:text-gray-200 font-semibold hover:text-purple-500 transition">Profil</a>
                    <a href="#" class="text-gray-700 dark:text-gray-200 font-semibold hover:text-purple-500 transition">Pesanan</a>

                    <!-- Logout -->
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="px-5 py-2 rounded-full bg-gradient-to-r from-red-500 to-pink-500 text-white font-semibold shadow-md hover:shadow-lg hover:scale-105 transition">
                            🚪 Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main -->
    <div class="py-12 min-h-screen bg-gradient-to-br from-pink-50 via-purple-50 to-blue-50 dark:from-gray-900 dark:via-gray-800 dark:to-black">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Container Glass -->
            <div class="bg-white/40 dark:bg-gray-800/50 shadow-2xl sm:rounded-3xl overflow-hidden 
                        backdrop-blur-2xl border border-white/40 dark:border-gray-700 p-10 animate-fadeIn">

                <!-- Hero Section -->
                <div class="flex flex-col md:flex-row items-center gap-10 mb-16">
                    <div class="relative group">
                        <div class="w-40 h-40 rounded-full bg-gradient-to-tr from-pink-400 via-purple-400 to-blue-400 p-1 group-hover:scale-105 transition">
                            <img class="w-36 h-36 rounded-full border-4 border-white shadow-2xl object-cover" 
                                 src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=random&size=200" 
                                 alt="Foto Profil">
                        </div>
                    </div>
                    <div class="flex-1 text-center md:text-left">
                        <h3 class="text-4xl font-extrabold text-gray-900 dark:text-gray-100">
                            Halo, <span class="text-transparent bg-clip-text bg-gradient-to-r from-pink-500 via-purple-500 to-blue-500">
                                {{ Auth::user()->name }}
                            </span> 👋
                        </h3>
                        <p class="text-lg text-gray-700 dark:text-gray-300 mt-2">{{ Auth::user()->email }}</p>
                        <span class="mt-4 inline-block px-6 py-2 rounded-full text-sm font-semibold 
                                     bg-gradient-to-r from-green-400 to-emerald-500 text-white shadow-md">
                            ⭐ Akun Aktif
                        </span>
                    </div>
                </div>

                <!-- Grid Data Pribadi -->
                <h3 class="text-2xl font-bold text-gray-800 dark:text-gray-200 mb-6">📋 Data Pribadi</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

                    @php
                        $cards = [
                            ['title' => '📱 Nomor HP', 'value' => Auth::user()->phone ?? 'Belum diisi', 'color' => 'purple'],
                            ['title' => '📍 Alamat', 'value' => Auth::user()->address ?? 'Belum diisi', 'color' => 'pink'],
                            ['title' => '🎂 Tanggal Lahir', 'value' => Auth::user()->birth_date ?? 'Belum diisi', 'color' => 'blue'],
                            ['title' => '🚻 Jenis Kelamin', 'value' => Auth::user()->gender ?? 'Belum diisi', 'color' => 'indigo'],
                            ['title' => '📝 Tentang Saya', 'value' => Auth::user()->bio ?? 'Belum ada bio', 'color' => 'emerald', 'span' => 'sm:col-span-2'],
                            ['title' => '🌐 Website / Sosial Media', 'value' => Auth::user()->website ?? 'Belum diisi', 'color' => 'sky', 'span' => 'sm:col-span-2'],
                        ];
                    @endphp

                    @foreach($cards as $index => $card)
                        <div class="relative group bg-gradient-to-br from-{{ $card['color'] }}-100 to-{{ $card['color'] }}-200/40 
                                    dark:from-{{ $card['color'] }}-900/30 dark:to-{{ $card['color'] }}-800/20 
                                    rounded-2xl shadow-lg p-6 hover:scale-105 hover:shadow-xl transition-all
                                    border border-{{ $card['color'] }}-200/50 dark:border-{{ $card['color'] }}-700
                                    {{ $card['span'] ?? '' }} animate-fadeIn delay-{{ $index }}">
                            <button class="absolute top-3 right-3 text-gray-400 hover:text-{{ $card['color'] }}-600 dark:hover:text-{{ $card['color'] }}-400 transition">✏️</button>
                            <p class="text-sm font-semibold text-gray-700 dark:text-gray-300">{{ $card['title'] }}</p>
                            <p class="text-xl font-bold text-gray-900 dark:text-gray-100 mt-2 group-hover:text-{{ $card['color'] }}-700 dark:group-hover:text-{{ $card['color'] }}-300 transition">
                                {{ $card['value'] }}
                            </p>
                        </div>
                    @endforeach
                </div>

                <!-- Menu Aksi -->
                <h3 class="text-2xl font-bold text-gray-800 dark:text-gray-200 mt-12 mb-6">⚡ Aksi Cepat</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                    <!-- Card Aksi -->
                    <a href="#" class="group bg-white/60 dark:bg-gray-800/60 backdrop-blur-xl border border-gray-200 dark:border-gray-700 
                                       rounded-2xl p-6 shadow-lg hover:shadow-2xl hover:scale-105 transition-all text-center">
                        <div class="mx-auto w-16 h-16 flex items-center justify-center rounded-full 
                                    bg-gradient-to-r from-blue-500 to-purple-500 text-white text-3xl shadow-md group-hover:scale-110 transition">
                            📦
                        </div>
                        <h4 class="mt-4 text-lg font-bold text-gray-900 dark:text-gray-100">Pesanan Saya</h4>
                        <p class="text-sm text-gray-600 dark:text-gray-300 mt-2">Lihat status & riwayat pesananmu</p>
                    </a>

                    <a href="#" class="group bg-white/60 dark:bg-gray-800/60 backdrop-blur-xl border border-gray-200 dark:border-gray-700 
                                       rounded-2xl p-6 shadow-lg hover:shadow-2xl hover:scale-105 transition-all text-center">
                        <div class="mx-auto w-16 h-16 flex items-center justify-center rounded-full 
                                    bg-gradient-to-r from-green-500 to-teal-500 text-white text-3xl shadow-md group-hover:scale-110 transition">
                            ⚙️
                        </div>
                        <h4 class="mt-4 text-lg font-bold text-gray-900 dark:text-gray-100">Pengaturan Akun</h4>
                        <p class="text-sm text-gray-600 dark:text-gray-300 mt-2">Edit profil & ubah kata sandi</p>
                    </a>

                    <a href="#" class="group bg-white/60 dark:bg-gray-800/60 backdrop-blur-xl border border-gray-200 dark:border-gray-700 
                                       rounded-2xl p-6 shadow-lg hover:shadow-2xl hover:scale-105 transition-all text-center">
                        <div class="mx-auto w-16 h-16 flex items-center justify-center rounded-full 
                                    bg-gradient-to-r from-pink-500 to-red-500 text-white text-3xl shadow-md group-hover:scale-110 transition">
                            💬
                        </div>
                        <h4 class="mt-4 text-lg font-bold text-gray-900 dark:text-gray-100">Bantuan & Support</h4>
                        <p class="text-sm text-gray-600 dark:text-gray-300 mt-2">Butuh bantuan? Hubungi tim support</p>
                    </a>

                </div>
            </div>
        </div>
    </div>

    <!-- Animasi fade-in -->
    <style>
        @keyframes fadeIn {
            from {opacity: 0; transform: translateY(20px);}
            to {opacity: 1; transform: translateY(0);}
        }
        .animate-fadeIn { animation: fadeIn 0.8s ease-in-out forwards; }
        .delay-0 { animation-delay: 0s; }
        .delay-1 { animation-delay: 0.1s; }
        .delay-2 { animation-delay: 0.2s; }
        .delay-3 { animation-delay: 0.3s; }
        .delay-4 { animation-delay: 0.4s; }
        .delay-5 { animation-delay: 0.5s; }
    </style>
</x-app-layout>

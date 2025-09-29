{{-- Memberitahu Blade untuk "memakai" bingkai dari file layouts.app --}}
@extends('layouts.app')

{{-- Mengisi judul halaman yang spesifik --}}
@section('title', 'Selamat Datang di NaturaMedika')

{{-- Mengisi konten utama halaman --}}
@section('content')

<header class="sticky top-0 z-30 border-b border-gray-200 bg-white/95 backdrop-blur">
    <div class="flex h-16 items-center justify-between px-4 sm:px-6">
        <div class="flex items-center">
            <button id="openSidebar" class="rounded-lg p-2 text-gray-600 hover:bg-gray-100 hover:text-emerald-600 lg:hidden">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" /></svg>
            </button>
                <div class="ml-2 lg:ml-0 flex items-center space-x-2">
                    <svg class="h-6 w-6 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                    <h1 class="text-xl font-bold text-gray-900">Daftar Dokter</h1>
                </div>
            </div>
            <div class="flex items-center space-x-3">
                <button class="inline-flex items-center rounded-lg bg-emerald-600 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-700">
                    <svg class="mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" /></svg>
                    Tambah Dokter
                </button>
        </div>
    </div>
</header>

<main class="custom-scrollbar p-4 sm:p-6 space-y-6">
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between space-y-4 sm:space-y-0">
                <div class="relative flex-1 max-w-md">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" /></svg>
    </div>
                    <input type="text" placeholder="Cari dokter..." class="block w-full pl-10 pr-3 py-2 border border-gray-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500">
                </div>
                <div class="flex items-center space-x-2 text-sm text-gray-600">
                    <span>Total:</span>
                    <span class="font-semibold text-emerald-600">{{ $doctors->total() }} dokter</span>
                </div>
            </div>
        </div>

        <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
            @forelse ($doctors as $doctor)
                <div class="hover-card bg-white rounded-xl shadow-sm border border-gray-200 p-6 flex flex-col">
                    <div class="flex items-start space-x-4">
                        <img src="{{ $doctor->photo ?? 'https://ui-avatars.com/api/?name=' . urlencode($doctor->name) . '&background=ecfdf5&color=059669' }}" alt="{{ $doctor->name }}" class="h-16 w-16 rounded-full object-cover">
                        <div class="flex-1 min-w-0">
                            <h3 class="text-lg font-semibold text-gray-900 truncate">{{ $doctor->name }}</h3>
                            <span class="inline-flex items-center px-2.5 py-0.5 mt-1 rounded-full text-xs font-medium bg-blue-100 text-blue-800">{{ $doctor->specialization ?? 'Dokter Umum' }}</span>
                        </div>
                    </div>
                    <div class="mt-4 pt-4 border-t border-gray-200 flex-grow">
                        <p class="text-sm text-gray-600">Jadwal: {{ $doctor->schedule ?? 'Hubungi untuk jadwal' }}</p>
                    </div>
                    <div class="mt-4">
                        <a href="{{ route('doctors.show', $doctor->id) }}" class="w-full inline-flex items-center justify-center px-4 py-2 bg-emerald-600 text-sm font-medium rounded-lg text-white hover:bg-emerald-700">
                            Lihat Detail
                        </a>
                    </div>
                </div>
            @empty
                <div class="md:col-span-2 xl:col-span-3 text-center py-12">
                    <h3 class="text-lg font-medium text-gray-900">Belum Ada Dokter</h3>
                    <p class="mt-1 text-sm text-gray-500">Saat ini belum ada data dokter yang tersedia.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-6">
            {{ $doctors->links() }}
        </div>
</main>
</div>

<script>
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');
    const openSidebar = document.getElementById('openSidebar');
    const closeSidebar = document.getElementById('closeSidebar');
    function showSidebar() { sidebar.classList.remove('-translate-x-full'); overlay.classList.remove('opacity-0', 'pointer-events-none'); }
    function hideSidebar() { sidebar.classList.add('-translate-x-full'); overlay.classList.add('opacity-0', 'pointer-events-none'); }
    openSidebar.addEventListener('click', showSidebar);
    closeSidebar.addEventListener('click', hideSidebar);
    overlay.addEventListener('click', hideSidebar);
</script>
</body>
</html>

@endsection
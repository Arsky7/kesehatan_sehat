{{-- Memberitahu Blade untuk "memakai" bingkai dari file layouts/app.blade.php --}}
@extends('layouts.app')

{{-- Mengisi slot 'title' di layout dengan judul yang spesifik untuk halaman ini --}}
@section('title', 'Dashboard - NaturaMedika')

{{-- Mendefinisikan konten unik yang akan dimasukkan ke dalam slot '@yield('content')' di layout --}}
@section('content')

<!-- Header Khusus untuk Halaman Dashboard -->
<header class="sticky top-0 z-30 border-b border-gray-200 bg-white/95 backdrop-blur">
    <div class="flex h-16 items-center justify-between px-4 sm:px-6">
        <div class="flex items-center">
            {{-- Tombol ini penting untuk membuka sidebar di mobile --}}
            <button id="openSidebar" class="rounded-lg p-2 text-gray-600 hover:bg-gray-100 hover:text-emerald-600 lg:hidden">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" /></svg>
            </button>
            <div class="ml-2 lg:ml-0 flex items-center space-x-2">
                <svg class="h-6 w-6 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>
                <h1 class="text-xl font-bold text-gray-900">Dashboard</h1>
            </div>
        </div>
        <div class="flex items-center space-x-3">
            <div class="hidden sm:flex items-center space-x-2 text-sm text-gray-500">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                <span id="currentTime"></span>
            </div>
        </div>
    </div>
</header>

<!-- Main Content Area -->
<main class="custom-scrollbar p-4 sm:p-6 space-y-6">
    <!-- Welcome Banner -->
    <div class="bg-gradient-to-r from-emerald-600 to-emerald-700 rounded-xl p-6 text-white shadow-lg">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold mb-2">Selamat Datang di Dashboard</h2>
                <p class="text-emerald-100 mb-4">Kelola sistem NaturaMedika dengan mudah dan efisien</p>
                <div class="text-sm bg-white/20 backdrop-blur rounded-lg px-3 py-1 inline-block">
                    📅 Hari ini: <span id="currentDate"></span>
                </div>
            </div>
            <div class="hidden md:block">
                <div class="bg-white/20 backdrop-blur rounded-full p-4">
                    <svg class="h-12 w-12 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" /></svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        <div class="hover-card rounded-xl bg-white p-6 shadow-sm border border-gray-200">
            <div class="flex items-center">
                <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-emerald-100">
                    <svg class="h-6 w-6 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Total Dokter</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $doctorCount ?? 'N/A' }}</p>
                </div>
            </div>
        </div>
        <div class="hover-card rounded-xl bg-white p-6 shadow-sm border border-gray-200">
            <div class="flex items-center">
                <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-blue-100">
                    <svg class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">Artikel</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $articleCount ?? 'N/A' }}</p>
                </div>
            </div>
        </div>
        <div class="hover-card rounded-xl bg-white p-6 shadow-sm border border-gray-200 sm:col-span-2 lg:col-span-1">
            <div class="flex items-center">
                <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-purple-100">
                    <svg class="h-6 w-6 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z" /></svg>
                </div>
                <div class="ml-4">
                    <p class="text-sm font-medium text-gray-600">User Terdaftar</p>
                    <p class="text-2xl font-bold text-gray-900">{{ $userCount ?? 'N/A' }}</p>
                        <p class="text-xs text-green-600">↗ +12 hari ini</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Activity Table -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-2">
                        <svg class="h-5 w-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v6a2 2 0 002 2h6a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" /></svg>
                        <h2 class="text-lg font-semibold text-gray-900">Aktivitas Terbaru</h2>
                    </div>
                    <button class="text-sm text-emerald-600 hover:text-emerald-700 font-medium">Lihat Semua</button>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal & Waktu</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aktivitas</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">User</th>
                            <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        {{-- Contoh data statis, ini bisa diganti dengan loop dari controller --}}
                        <tr class="table-row hover:bg-emerald-50">
                            <td class="px-6 py-4 whitespace-nowrap"><div class="text-sm font-medium text-gray-900">21-09-2025</div><div class="text-sm text-gray-500">14:32 WIB</div></td>
                            <td class="px-6 py-4 whitespace-nowrap"><div class="text-sm font-medium text-gray-900">Menambahkan Artikel</div><div class="text-sm text-gray-500">Artikel kesehatan baru</div></td>
                            <td class="px-6 py-4 whitespace-nowrap"><div class="text-sm font-medium text-gray-900">Admin</div></td>
                            <td class="px-6 py-4 whitespace-nowrap"><span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">Berhasil</span></td>
                        </tr>
                        <tr class="table-row hover:bg-emerald-50">
                            <td class="px-6 py-4 whitespace-nowrap"><div class="text-sm font-medium text-gray-900">20-09-2025</div><div class="text-sm text-gray-500">10:15 WIB</div></td>
                            <td class="px-6 py-4 whitespace-nowrap"><div class="text-sm font-medium text-gray-900">Registrasi User Baru</div><div class="text-sm text-gray-500">Pendaftaran pasien baru</div></td>
                            <td class="px-6 py-4 whitespace-nowrap"><div class="text-sm font-medium text-gray-900">Rizky</div></td>
                            <td class="px-6 py-4 whitespace-nowrap"><span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">Berhasil</span></td>
                        </tr>
                    </tbody>
                </table>
        </div>
    </div>
    
        <!-- Quick Actions -->
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <a href="{{ route('doctors.index') }}" class="hover-card group flex items-center rounded-xl bg-white p-4 shadow-sm border border-gray-200">
                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-emerald-100 group-hover:bg-emerald-200 transition-colors">
                    <svg class="h-5 w-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-gray-900">Kelola Dokter</p>
                    <p class="text-xs text-gray-500">Tambah & edit dokter</p>
                </div>
            </a>
            <a href="{{ route('articles.index') }}" class="hover-card group flex items-center rounded-xl bg-white p-4 shadow-sm border border-gray-200">
                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-blue-100 group-hover:bg-blue-200 transition-colors">
                    <svg class="h-5 w-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                </div>
                <div class="ml-3">
                    <p class="text-sm font-medium text-gray-900">Kelola Artikel</p>
                    <p class="text-xs text-gray-500">Buat artikel baru</p>
                </div>
            </a>
        </div>
</main>
</div>

{{-- Script untuk jam dan tanggal --}}
<script>
// JavaScript tetap sama, tidak perlu diubah
const sidebar = document.getElementById('sidebar');
const overlay = document.getElementById('overlay');
const openSidebar = document.getElementById('openSidebar');
const closeSidebar = document.getElementById('closeSidebar');

function showSidebar() {
    sidebar.classList.remove('-translate-x-full');
    overlay.classList.remove('opacity-0', 'pointer-events-none');
}
function hideSidebar() {
    sidebar.classList.add('-translate-x-full');
    overlay.classList.add('opacity-0', 'pointer-events-none');
}
openSidebar.addEventListener('click', showSidebar);
closeSidebar.addEventListener('click', hideSidebar);
overlay.addEventListener('click', hideSidebar);

document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && !sidebar.classList.contains('-translate-x-full')) {
        hideSidebar();
    }
});

    function updateCurrentTime() {
        const now = new Date();
        const timeString = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', hour12: false });
        const dateString = now.toLocaleDateString('id-ID', { day: '2-digit', month: 'long', year: 'numeric' });
        
        const timeElement = document.getElementById('currentTime');
        const dateElement = document.getElementById('currentDate');

        if (timeElement) timeElement.textContent = timeString;
        if (dateElement) dateElement.textContent = dateString;
    }

    document.addEventListener('DOMContentLoaded', () => {
        updateCurrentTime();
        setInterval(updateCurrentTime, 1000);
    });

window.addEventListener('resize', () => {
    if (window.innerWidth >= 1024) {
        hideSidebar();
    }
});
</script>
</body>
</html>

@endsection
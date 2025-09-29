<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'NaturaMedika')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        emerald: {
                            50: '#ecfdf5', 100: '#d1fae5', 200: '#a7f3d0', 300: '#6ee7b7',
                            400: '#34d399', 500: '#10b981', 600: '#059669', 700: '#047857',
                            800: '#065f46', 900: '#064e3b'
                        }
                    }
                }
            }
        }
    </script>
    <style>
        .sidebar-transition { transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1); }
        .hover-card { transition: all 0.3s ease; }
        .hover-card:hover { transform: translateY(-2px); box-shadow: 0 10px 25px -5px rgba(0,0,0,.1), 0 10px 10px -5px rgba(0,0,0,.04); }
        .custom-scrollbar { scrollbar-width: thin; scrollbar-color: #10b981 #f3f4f6; }
        .custom-scrollbar::-webkit-scrollbar { width: 6px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #f3f4f6; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #10b981; border-radius: 3px; }
    </style>
</head>
<body class="bg-gray-50 font-inter">

<aside id="sidebar" class="fixed left-0 top-0 z-50 h-screen w-64 transform bg-white shadow-xl sidebar-transition -translate-x-full lg:translate-x-0">
    <div class="flex h-16 items-center justify-between border-b border-gray-200 px-4">
        {{-- PERBAIKAN: Membungkus logo dan judul dengan link ke halaman home --}}
        <a href="{{ route('home') }}" class="flex items-center space-x-2">
            <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-600">
                <span class="text-lg">🌿</span>
            </div>
            <h1 class="text-xl font-bold text-emerald-700">NaturaMedika</h1>
        </a>
        <button id="closeSidebar" class="rounded-lg p-2 text-gray-400 hover:bg-gray-100 hover:text-gray-600 lg:hidden">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
        </button>
    </div>
<a href="{{ route('dashboard') }}" class="sidebar-link group flex items-center rounded-lg px-3 py-3 text-sm font-medium text-gray-700 hover:bg-emerald-50 hover:text-emerald-700 transition-all duration-200 {{ request()->routeIs('dashboard') ? 'bg-emerald-100 text-emerald-700 border-r-4 border-emerald-600 font-semibold' : '' }}">
    <svg class="mr-3 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" /></svg>
    Dashboard
</a>
        <a href="{{ route('doctors.index') }}" class="sidebar-link group flex items-center rounded-lg px-3 py-3 text-sm font-medium text-gray-700 hover:bg-emerald-50 hover:text-emerald-700 transition-all duration-200 {{ request()->routeIs('doctors.index') || request()->routeIs('doctors.show') ? 'bg-emerald-100 text-emerald-700 border-r-4 border-emerald-600 font-semibold' : '' }}">
            <svg class="mr-3 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" /></svg>
            Layanan Dokter
        </a>
        <a href="{{ route('articles.index') }}" class="sidebar-link group flex items-center rounded-lg px-3 py-3 text-sm font-medium text-gray-700 hover:bg-emerald-50 hover:text-emerald-700 transition-all duration-200 {{ request()->routeIs('articles.index') ? 'bg-emerald-100 text-emerald-700 border-r-4 border-emerald-600 font-semibold' : '' }}">
            <svg class="mr-3 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
            Artikel Kesehatan
        </a>
    </nav>
    <div class="border-t border-gray-200 p-4">
        @auth
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="flex w-full items-center justify-center rounded-lg bg-red-600 px-4 py-3 text-sm font-medium text-white hover:bg-red-700">Logout</button>
            </form>
        @else
            <a href="{{ route('login') }}" class="flex w-full items-center justify-center rounded-lg bg-emerald-600 px-4 py-3 text-sm font-medium text-white hover:bg-emerald-700">Login</a>
        @endauth
    </div>
</aside>

<div id="overlay" class="fixed inset-0 z-40 bg-black bg-opacity-50 transition-opacity duration-300 opacity-0 pointer-events-none lg:hidden"></div>

<div class="lg:ml-64">
    @yield('content')
</div>

<script>
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('overlay');
    const closeSidebar = document.getElementById('closeSidebar');

    document.addEventListener('DOMContentLoaded', () => {
        const openSidebar = document.getElementById('openSidebar');
        if (openSidebar) {
            openSidebar.addEventListener('click', showSidebar);
        }
    });

    if (closeSidebar && overlay) {
        function showSidebar() { sidebar.classList.remove('-translate-x-full'); overlay.classList.remove('opacity-0', 'pointer-events-none'); }
        function hideSidebar() { sidebar.classList.add('-translate-x-full'); overlay.classList.add('opacity-0', 'pointer-events-none'); }
        closeSidebar.addEventListener('click', hideSidebar);
        overlay.addEventListener('click', hideSidebar);
    }
</script>
</body>
</html>



{{-- resources/views/list-dokter.blade.php --}}
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>NaturaMedika - Layanan Dokter</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">

  {{-- Navbar --}}
  <header class="bg-white shadow sticky top-0 z-50">
    <div class="container mx-auto flex items-center justify-between px-4 py-3">
      <h1 class="text-xl font-bold text-emerald-600">🌿 NaturaMedika</h1>
      <nav class="hidden md:flex space-x-6 items-center">
        <a href="{{ route('dashboard') }}" class="hover:text-emerald-600">Beranda</a>
        <a href="{{ route('list-dokter') }}" class="hover:text-emerald-600 font-semibold">Layanan Dokter</a>
        <a href="{{ route('artikel') }}" class="hover:text-emerald-600">Artikel</a>
        <a href="{{ route('kontak') }}" class="hover:text-emerald-600">Kontak</a>

        <button id="menuButton" class="ml-4 focus:outline-none">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M4 6h16M4 12h16M4 18h16"/>
          </svg>
        </button>
      </nav>

      {{-- Mobile Menu --}}
      <button id="menuButtonMobile" class="md:hidden focus:outline-none">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M4 6h16M4 12h16M4 18h16"/>
        </svg>
      </button>
    </div>
  </header>

  {{-- Overlay & Dropdown --}}
  <div id="overlay" class="hidden fixed inset-0 bg-black bg-opacity-50 z-40"></div>
  <div id="dropdownMenu" class="hidden fixed top-0 right-0 h-full bg-white shadow-lg z-50 transform translate-x-full transition-transform duration-300 w-4/5 md:w-72">
    <div class="flex justify-between items-center p-4 border-b">
      <h2 class="font-bold">Menu</h2>
      <button id="closeMenu" class="text-gray-600 hover:text-red-500">✕</button>
    </div>
    <div class="flex flex-col p-4 space-y-4">
      <a href="{{ route('dashboard') }}" class="flex items-center space-x-2 hover:text-emerald-600">🏠 Home</a>
      <a href="{{ route('list-dokter') }}" class="flex items-center space-x-2 hover:text-emerald-600">🩺 Layanan Dokter</a>
      <a href="{{ route('artikel') }}" class="flex items-center space-x-2 hover:text-emerald-600">📖 Artikel</a>
      <a href="{{ route('login') }}" class="bg-emerald-500 text-white text-center py-2 rounded-lg hover:bg-emerald-600">LOGIN</a>
    </div>
  </div>

  {{-- Layanan Dokter --}}
  <section class="pt-24 bg-teal-600 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 py-12">
      <h2 class="text-white text-2xl md:text-3xl font-bold mb-10 text-center">Layanan Dokter</h2>

      {{-- Grid Responsif --}}
      <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-8 text-center">
        @foreach($doctors as $doctor)
        <a href="{{ route('dokter.detail', $doctor->id) }}" class="bg-white rounded-2xl shadow-md p-6 hover:scale-105 transition">
          <img src="{{ asset('img/' . $doctor->image) }}" alt="{{ $doctor->name }}" class="mx-auto w-16 h-16 mb-4">
          <p class="font-semibold text-gray-800 text-sm sm:text-base">{{ $doctor->name }}</p>
          <p class="text-gray-500 text-sm">{{ $doctor->specialist }}</p>
        </a>
        @endforeach
      </div>
    </div>
  </section>

  {{-- Script --}}
  <script>
    const menuButton = document.getElementById("menuButton");
    const menuButtonMobile = document.getElementById("menuButtonMobile");
    const dropdownMenu = document.getElementById("dropdownMenu");
    const closeMenu = document.getElementById("closeMenu");
    const overlay = document.getElementById("overlay");

    function openMenu() {
      dropdownMenu.classList.remove("hidden");
      overlay.classList.remove("hidden");
      setTimeout(() => { dropdownMenu.classList.remove("translate-x-full"); }, 10);
    }

    function closeMenuFunc() {
      dropdownMenu.classList.add("translate-x-full");
      overlay.classList.add("hidden");
      setTimeout(() => { dropdownMenu.classList.add("hidden"); }, 300);
    }

    menuButton.addEventListener("click", openMenu);
    menuButtonMobile.addEventListener("click", openMenu);
    closeMenu.addEventListener("click", closeMenuFunc);
    overlay.addEventListener("click", closeMenuFunc);
  </script>
</body>
</html>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard NaturaMedika</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50">

<div class="bg-gray-50 flex flex-col min-h-screen">
  <!-- Sidebar -->
    <aside class="bg-white w-64 shadow-md hidden md:flex flex-col">
    <div class="p-4 font-bold text-emerald-600 text-xl">🌿 NaturaMedika</div>
    <nav class="mt-6 flex-1 flex flex-col">
      <a href="dashboard.html" class="block px-4 py-2 hover:bg-emerald-100 rounded">🏠 Dashboard</a>
      <a href="list-dokter.html" class="block px-4 py-2 hover:bg-emerald-100 rounded">🩺 Layanan Dokter</a>
      <a href="artikel.html" class="block px-4 py-2 hover:bg-emerald-100 rounded">📖 Artikel</a>
      <a href="login.php" class="block mt-auto px-4 py-2 bg-emerald-500 text-white text-center rounded hover:bg-emerald-600">LOGOUT</a>
    </nav>
  </aside>

  <!-- Main Content -->
  <div class="flex-1 flex flex-col overflow-hidden">
    <!-- Header -->
    <header class="bg-white shadow sticky top-0 z-50">
      <div class="flex items-center justify-between px-4 py-3">
        <h1 class="text-xl font-bold text-emerald-600">Dashboard</h1>
        <button id="menuButtonMobile" class="md:hidden focus:outline-none">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
          </svg>
        </button>
      </div>
    </header>

    <!-- Scrollable Main -->
    <main class="flex-1 overflow-y-auto p-6 space-y-6">
      <!-- Hero / Welcome Section -->
      <div class="bg-emerald-600 text-white p-6 rounded-lg">
        <div class="md:flex md:items-center md:justify-between">
          <div class="md:max-w-lg text-center md:text-left">
            <h2 class="text-3xl font-bold mb-4">Selamat Datang di NaturaMedika</h2>
            <p class="mb-6">Temukan berbagai informasi kesehatan dan konsultasi dengan dokter ahli kapan saja</p>
            <div class="flex flex-wrap gap-3 justify-center md:justify-start mb-6">
              <a href="#" class="bg-white text-emerald-600 px-4 py-2 rounded-lg hover:bg-gray-100">Artikel Kesehatan</a>
              <a href="#" class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600">Hubungi Darurat</a>
            </div>

            <!-- Form Pencarian Dokter -->
            <div class="bg-white p-4 rounded-lg text-black">
              <select class="w-full border p-2 rounded mb-3">
                <option>Pilih Spesialis</option>
                <option>Dokter Anak</option>
                <option>Dokter Gigi</option>
                <option>Psikolog</option>
              </select>
              <input type="text" placeholder="Cari Nama Dokter" class="w-full border p-2 rounded mb-3">
              <button class="w-full bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700">Cari</button>
            </div>
          </div>

          <!-- Gambar Hero -->
          <div class="hidden md:block md:ml-6">
            <img src="{{ asset('img/dokter.png') }}" alt="Hero Image" class="max-w-sm rounded-lg shadow">
          </div>
        </div>
      </div>


      <!-- Mobile Menu Overlay -->
      <div id="overlay" class="hidden fixed inset-0 bg-black bg-opacity-50 z-40"></div>

      <!-- Mobile Dropdown Menu -->
      <div id="dropdownMenu" 
           class="hidden fixed top-0 right-0 h-full bg-white shadow-lg z-50 transform translate-x-full transition-transform duration-300 w-4/5 md:w-72">
        <div class="flex justify-between items-center p-4 border-b">
          <h2 class="font-bold">Menu</h2>
          <button id="closeMenu" class="text-gray-600 hover:text-red-500">✕</button>
        </div>
        <div class="flex flex-col p-4 space-y-4">
          <a href="dashboard.html" class="flex items-center space-x-2 hover:text-emerald-600"><span>🏠</span><span>Dashboard</span></a>
          <a href="list-dokter.html" class="flex items-center space-x-2 hover:text-emerald-600"><span>🩺</span><span>Layanan Dokter</span></a>
          <a href="artikel.html" class="flex items-center space-x-2 hover:text-emerald-600"><span>📖</span><span>Artikel</span></a>
          <a href="login.php" class="bg-emerald-500 text-white text-center py-2 rounded-lg hover:bg-emerald-600">LOGOUT</a>
        </div>
      </div>

      <!-- Dashboard Content -->
      <main class="flex-1 overflow-y-auto p-6">
        <!-- Statistik Cards -->
        <div class="grid gap-6 md:grid-cols-3 mb-6">
          <div class="bg-white p-6 rounded-lg shadow text-center">
            <h4 class="font-semibold text-lg mb-2">Total Dokter</h4>
            <p class="text-emerald-600 text-2xl font-bold">24</p>
          </div>
          <div class="bg-white p-6 rounded-lg shadow text-center">
            <h4 class="font-semibold text-lg mb-2">Artikel</h4>
            <p class="text-emerald-600 text-2xl font-bold">56</p>
          </div>
          <div class="bg-white p-6 rounded-lg shadow text-center">
            <h4 class="font-semibold text-lg mb-2">Pasien Terdaftar</h4>
            <p class="text-emerald-600 text-2xl font-bold">120</p>
          </div>
        </div>

        <!-- Daftar Dokter -->
        <section class="mb-6">
          <h3 class="text-2xl font-bold mb-4">Daftar Dokter</h3>
          <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            <div class="bg-white p-4 rounded-lg shadow text-center">
              <img src="img/dokter1.jpg" alt="Foto Dokter" class="w-20 h-20 rounded-full mx-auto mb-3">
              <h4 class="font-semibold">Prof. Dr. Abdul Aziz</h4>
              <p>Spesialis Penyakit Dalam</p>
              <a href="#" class="text-blue-600 text-sm mt-2 inline-block">Lihat Profil</a>
            </div>
            <div class="bg-white p-4 rounded-lg shadow text-center">
              <img src="img/dokter2.jpg" alt="Foto Dokter" class="w-20 h-20 rounded-full mx-auto mb-3">
              <h4 class="font-semibold">Dr. Ahmad Rizwan</h4>
              <p>Spesialis Jantung</p>
              <a href="#" class="text-blue-600 text-sm mt-2 inline-block">Lihat Profil</a>
            </div>
            <div class="bg-white p-4 rounded-lg shadow text-center">
              <img src="img/dokter3.jpg" alt="Foto Dokter" class="w-20 h-20 rounded-full mx-auto mb-3">
              <h4 class="font-semibold">Dr. Farel Mobile</h4>
              <p>Spesialis Anak</p>
              <a href="#" class="text-blue-600 text-sm mt-2 inline-block">Lihat Profil</a>
            </div>
          </div>
        </section>

        <!-- Recent Artikel -->
        <section class="mb-6">
          <h3 class="text-2xl font-bold mb-4">Artikel Terbaru</h3>
          <div class="grid gap-6 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4">
            <div class="bg-white text-gray-800 rounded-lg shadow overflow-hidden">
              <img src="img/lipstik.jpg" alt="Artikel" class="w-full h-40 object-cover">
              <div class="p-3">
                <h4 class="font-semibold text-sm">7 Tips Memakai Lipstick agar tahan lama</h4>
              </div>
            </div>
            <div class="bg-white text-gray-800 rounded-lg shadow overflow-hidden">
              <img src="img/garam.jpg" alt="Artikel" class="w-full h-40 object-cover">
              <div class="p-3">
                <h4 class="font-semibold text-sm">Garam Cina: Manfaat, Risiko, Aturan Konsumsinya</h4>
              </div>
            </div>
          </div>
        </section>

        
        <!-- Testimoni -->
        <section class="py-12 bg-gray-50">
          <div class="container mx-auto px-4">
            <h3 class="text-2xl font-bold mb-6 text-center">Kata Mereka Tentang NaturaMedika</h3>
            <div class="grid gap-6 md:grid-cols-3">
              @foreach ($testimonials as $testi)
                <div class="p-6 bg-white rounded-lg shadow text-center">
                  <img src="{{ asset('img/' . $testi->photo) }}" alt="User" class="w-16 h-16 rounded-full mx-auto mb-3">
                  <p class="italic">"{{ $testi->message }}"</p>
                  <div class="text-yellow-500 text-lg mt-2">
                    @for ($i = 1; $i <= 5; $i++)
                      @if($i <= $testi->rating)
                        ★
                      @else
                        ☆
                      @endif
                    @endfor
                  </div>
                  <h4 class="mt-3 font-semibold">{{ $testi->name }}</h4>
                </div>
              @endforeach
            </div>
          </div>
        </section>

      </main>
    </div>
  </div>

  <footer class="bg-emerald-600 text-white py-8">
    <div class="container mx-auto px-4 grid md:grid-cols-3 gap-6">
      <div>
        <h4 class="font-bold mb-2">NaturaMedika</h4>
        <p>Sehat Dari Mana Saja</p>
      </div>
      <div>
        <h4 class="font-bold mb-2">Menu</h4>
        <ul>
          <li><a href="#">Beranda</a></li>
          <li><a href="#">Artikel Kesehatan</a></li>
          <li><a href="#">Tentang Kami</a></li>
          <li><a href="#">Kontak</a></li>
        </ul>
      </div>
      <div>
        <h4 class="font-bold mb-2">Ikuti Kami</h4>
        <div class="flex space-x-4">
          <!-- Facebook -->
          <a href="#" class="text-gray-600 hover:text-blue-600">
            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" 
                 viewBox="0 0 24 24" class="w-6 h-6">
              <path d="M22 12c0-5.52-4.48-10-10-10S2 6.48 2 12c0 5 3.66 9.13 8.44 9.88v-6.99H7.9v-2.89h2.54V9.41c0-2.5 
                       1.49-3.89 3.77-3.89 1.09 0 2.24.2 2.24.2v2.46h-1.26c-1.24 
                       0-1.63.77-1.63 1.56v1.87h2.78l-.44 2.89h-2.34v6.99C18.34 
                       21.13 22 17 22 12Z"/>
            </svg>
          </a>
          <!-- Instagram -->
          <a href="#" class="text-gray-600 hover:text-pink-500">
            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" 
                 viewBox="0 0 24 24" class="w-6 h-6">
              <path d="M7 2C4.243 2 2 4.243 2 7v10c0 
                       2.757 2.243 5 5 5h10c2.757 0 
                       5-2.243 5-5V7c0-2.757-2.243-5-5-5H7zm10 
                       2c1.654 0 3 1.346 3 3v10c0 1.654-1.346 
                       3-3 3H7c-1.654 0-3-1.346-3-3V7c0-1.654 
                       1.346-3 3-3h10zm-5 3c-2.757 
                       0-5 2.243-5 5s2.243 5 5 5 
                       5-2.243 5-5-2.243-5-5-5zm0 
                       2c1.654 0 3 1.346 3 3s-1.346 
                       3-3 3-3-1.346-3-3 1.346-3 
                       3-3zm4.5-2a1.5 1.5 0 100 3 
                       1.5 1.5 0 000-3z"/>
            </svg>
          </a>
          <!-- YouTube -->
          <a href="#" class="text-gray-600 hover:text-red-600">
            <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor" 
                 viewBox="0 0 24 24" class="w-6 h-6">
              <path d="M21.8 8.001a2.75 2.75 0 00-1.94-1.948C18.26 
                       5.5 12 5.5 12 5.5s-6.26 0-7.86.553A2.75 
                       2.75 0 002.2 8.001C1.65 9.61 1.65 12 1.65 
                       12s0 2.39.55 3.999a2.75 2.75 0 001.94 
                       1.948C5.74 18.5 12 18.5 12 18.5s6.26 0 
                       7.86-.553a2.75 2.75 0 001.94-1.948C22.35 
                       14.39 22.35 12 22.35 12s0-2.39-.55-3.999zM10 
                       14.65v-5.3L15.2 12 10 14.65z"/>
            </svg>
          </a>
        </div>
      </div>
    </div>
  </footer>
  <script>
    const menuButtonMobile = document.getElementById("menuButtonMobile");
    const dropdownMenu = document.getElementById("dropdownMenu");
    const overlay = document.getElementById("overlay");
    const closeMenu = document.getElementById("closeMenu");

    function openMenu() {
      dropdownMenu.classList.remove("hidden");
      overlay.classList.remove("hidden");
      setTimeout(() => {
        dropdownMenu.classList.remove("translate-x-full");
      }, 10);
    }

    function closeMenuFunc() {
      dropdownMenu.classList.add("translate-x-full");
      overlay.classList.add("hidden");
      setTimeout(() => {
        dropdownMenu.classList.add("hidden");
      }, 300);
    }

    menuButtonMobile.addEventListener("click", openMenu);
    closeMenu.addEventListener("click", closeMenuFunc);
    overlay.addEventListener("click", closeMenuFunc);
  </script>
</body>
</html>

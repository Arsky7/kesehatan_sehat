@extends('layouts.app')

@section('title', 'Selamat Datang di NaturaMedika')

@section('content')

<header class="sticky top-0 z-30 border-b border-gray-200 bg-white/95 backdrop-blur">
    <div class="flex h-16 items-center justify-between px-4 sm:px-6">
        <div class="flex items-center">
            <button id="openSidebar" class="rounded-lg p-2 text-gray-600 hover:bg-gray-100 hover:text-emerald-600 lg:hidden">
          <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
          </svg>
            </button>
        <h1 class="ml-2 text-xl font-bold text-gray-900 lg:ml-0">Dashboard</h1>
      </div>
      
      <div class="flex items-center space-x-3">
        <!-- Search Bar (New Feature) -->
        <div class="relative hidden md:block">
            <input type="text" placeholder="Cari dokter atau artikel..." class="pl-10 pr-4 py-2 rounded-full border border-gray-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent text-sm">
            <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
        </div>

        <!-- Notifications (New Feature) -->
        <button class="relative rounded-lg p-2 text-gray-600 hover:bg-gray-100 hover:text-emerald-600">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
            </svg>
            <span class="absolute top-1 right-1 block h-2 w-2 rounded-full bg-red-500 ring-2 ring-white"></span>
        </button>

        <div class="hidden sm:flex items-center space-x-2 text-sm text-gray-500">
          <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
          <span id="currentTime"></span>
        </div>
        </div>
    </div>
</header>

<main class="custom-scrollbar p-4 sm:p-6 space-y-6">
    <!-- Hero Section -->
    <div class="relative rounded-xl p-6 sm:p-8 text-white shadow-lg overflow-hidden" 
         style="background: linear-gradient(135deg, #10B981, #059669); min-height: 300px;">
        <!-- Background Image Overlay (New Feature) -->
        <div class="absolute inset-0 bg-cover bg-center opacity-20" 
             style="background-image: url('https://images.unsplash.com/photo-1532938911079-cd4f063ce086?auto=format&fit=crop&w=1200&q=80');"></div>
        
        <div class="relative z-10 lg:flex lg:items-center lg:justify-between">
            <div class="max-w-lg">
                <h2 class="mb-4 text-3xl font-bold sm:text-4xl">
                    Selamat Datang di 
                    <span class="text-emerald-200">NaturaMedika</span>
                </h2>
                <p class="mb-6 text-emerald-100 leading-relaxed">
                    Platform kesehatan terpercaya untuk konsultasi dengan dokter ahli dan akses informasi kesehatan terkini kapan saja, di mana saja.
                </p>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('articles.index') }}" class="inline-flex items-center rounded-lg bg-white px-4 py-2 text-sm font-medium text-emerald-600 hover:bg-emerald-50 transition-colors duration-200 shadow-md">
                        <svg class="mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                        </svg>
                        Baca Artikel
                    </a>
                    <a href="tel:119" class="inline-flex items-center rounded-lg bg-red-500 px-4 py-2 text-sm font-medium text-white hover:bg-red-600 transition-colors duration-200 shadow-md">
                        <svg class="mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                        </svg>
                        Darurat 119
                    </a>
                    <!-- New CTA for Consultation -->
                  
                </div>
            </div>
            <div class="mt-8 lg:mt-0 lg:ml-8">
                <div class="relative">
                    <div class="absolute -inset-4 rounded-lg bg-white/10 blur-lg"></div>
                    <img src="https://images.unsplash.com/photo-1559839734-2b71ea197ec2?w=400&h=300&fit=crop&crop=face" 
                         alt="Medical Professional" 
                         class="relative rounded-lg shadow-2xl w-full max-w-sm mx-auto object-cover h-64">
                </div>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
      <div class="hover-card rounded-xl bg-white p-6 shadow-sm border border-gray-200 transform transition-transform duration-200 hover:scale-105">
        <div class="flex items-center">
          <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-emerald-100">
            <svg class="h-6 w-6 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
            </svg>
          </div>
          <div class="ml-4">
            <p class="text-sm font-medium text-gray-600">Total Dokter</p>
            <p class="text-2xl font-bold text-gray-900">{{ isset($doctors) ? count($doctors) : 24 }}</p>
          </div>
        </div>
      </div>

      <div class="hover-card rounded-xl bg-white p-6 shadow-sm border border-gray-200 transform transition-transform duration-200 hover:scale-105">
        <div class="flex items-center">
          <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-blue-100">
            <svg class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
            </svg>
          </div>
          <div class="ml-4">
            <p class="text-sm font-medium text-gray-600">Artikel Kesehatan</p>
            <p class="text-2xl font-bold text-gray-900">56</p>
          </div>
        </div>
      </div>

      <div class="hover-card rounded-xl bg-white p-6 shadow-sm border border-gray-200 sm:col-span-2 lg:col-span-1 transform transition-transform duration-200 hover:scale-105">
        <div class="flex items-center">
          <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-purple-100">
            <svg class="h-6 w-6 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z" />
            </svg>
          </div>
          <div class="ml-4">
            <p class="text-sm font-medium text-gray-600">Pasien Terdaftar</p>
            <p class="text-2xl font-bold text-gray-900">120</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Doctor List Section -->
    <section class="space-y-4">
      <div class="flex items-center justify-between">
        <h3 class="text-2xl font-bold text-gray-900">Tim Dokter Terbaik</h3>
        <a href="{{ route('doctors.index') }}" class="text-emerald-600 hover:text-emerald-700 text-sm font-medium">
          Lihat Semua →
        </a>
      </div>
      
      <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @if(isset($doctors) && count($doctors) > 0)
          @foreach($doctors->take(3) as $doctor)
          <div class="hover-card rounded-xl bg-white p-6 shadow-sm border border-gray-200 text-center transform transition-transform duration-200 hover:scale-105">
            <div class="mb-4">
              <img src="{{ $doctor->photo ?? 'https://ui-avatars.com/api/?name=' . urlencode($doctor->name) }}" 
                   alt="{{ $doctor->name }}" 
                   class="mx-auto h-20 w-20 rounded-full object-cover border-2 border-emerald-300 p-0.5">
            </div>
            <h4 class="text-lg font-semibold text-gray-900">{{ $doctor->name }}</h4>
            <p class="text-sm text-gray-600 mb-2">{{ $doctor->specialization ?? 'Dokter Umum' }}</p>
            <div class="flex items-center justify-center text-yellow-400 mb-3">
              <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
              </svg>
              <span class="ml-1 text-sm text-gray-600">{{ $doctor->rating ?? '4.9' }} ({{ $doctor->review_count ?? '150+' }} review)</span>
            </div>
            <a href="{{ route('doctors.show', $doctor->id) }}" class="inline-flex items-center text-emerald-600 hover:text-emerald-700 text-sm font-medium">
              Lihat Profil
              <svg class="ml-1 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
              </svg>
            </a>
          </div>
          @endforeach
        @else
          <!-- Default doctor cards jika tidak ada data -->
          <div class="hover-card rounded-xl bg-white p-6 shadow-sm border border-gray-200 text-center transform transition-transform duration-200 hover:scale-105">
            <div class="mb-4">
              <img src="https://images.unsplash.com/photo-1612349317150-e413f6a5b16d?w=100&h=100&fit=crop&crop=face" 
                   alt="Dr. Abdul Aziz" 
                   class="mx-auto h-20 w-20 rounded-full object-cover border-2 border-emerald-300 p-0.5">
            </div>
            <h4 class="text-lg font-semibold text-gray-900">Prof. Dr. Abdul Aziz</h4>
            <p class="text-sm text-gray-600 mb-2">Spesialis Penyakit Dalam</p>
            <div class="flex items-center justify-center text-yellow-400 mb-3">
              <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
              </svg>
              <span class="ml-1 text-sm text-gray-600">4.9 (150+ review)</span>
            </div>
            <a href="{{ route('doctors.index') }}" class="inline-flex items-center text-emerald-600 hover:text-emerald-700 text-sm font-medium">
              Lihat Profil
              <svg class="ml-1 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
              </svg>
            </a>
          </div>

          <div class="hover-card rounded-xl bg-white p-6 shadow-sm border border-gray-200 text-center transform transition-transform duration-200 hover:scale-105">
            <div class="mb-4">
              <img src="https://images.unsplash.com/photo-1582750433449-648ed127bb54?w=100&h=100&fit=crop&crop=face" 
                   alt="Dr. Ahmad Rizwan" 
                   class="mx-auto h-20 w-20 rounded-full object-cover border-2 border-emerald-300 p-0.5">
            </div>
            <h4 class="text-lg font-semibold text-gray-900">Dr. Ahmad Rizwan</h4>
            <p class="text-sm text-gray-600 mb-2">Spesialis Jantung</p>
            <div class="flex items-center justify-center text-yellow-400 mb-3">
              <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
              </svg>
              <span class="ml-1 text-sm text-gray-600">4.8 (200+ review)</span>
            </div>
            <a href="{{ route('doctors.index') }}" class="inline-flex items-center text-emerald-600 hover:text-emerald-700 text-sm font-medium">
              Lihat Profil
              <svg class="ml-1 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
              </svg>
            </a>
          </div>

          <div class="hover-card rounded-xl bg-white p-6 shadow-sm border border-gray-200 text-center transform transition-transform duration-200 hover:scale-105">
            <div class="mb-4">
              <img src="https://images.unsplash.com/photo-1559839734-2b71ea197ec2?w=100&h=100&fit=crop&crop=face" 
                   alt="Dr. Farel Mobile" 
                   class="mx-auto h-20 w-20 rounded-full object-cover border-2 border-emerald-300 p-0.5">
            </div>
            <h4 class="text-lg font-semibold text-gray-900">Dr. Farel Mobile</h4>
            <p class="text-sm text-gray-600 mb-2">Spesialis Anak</p>
            <div class="flex items-center justify-center text-yellow-400 mb-3">
              <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
              </svg>
              <span class="ml-1 text-sm text-gray-600">4.9 (120+ review)</span>
            </div>
            <a href="{{ route('doctors.index') }}" class="inline-flex items-center text-emerald-600 hover:text-emerald-700 text-sm font-medium">
              Lihat Profil
              <svg class="ml-1 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
              </svg>
            </a>
          </div>
        @endif
      </div>
    </section>

    <!-- Latest Articles Section (New Feature) -->
    <section class="space-y-4">
        <div class="flex items-center justify-between">
            <h3 class="text-2xl font-bold text-gray-900">Artikel Kesehatan Terbaru</h3>
            <a href="{{ route('articles.index') }}" class="text-emerald-600 hover:text-emerald-700 text-sm font-medium">
                Lihat Semua →
            </a>
        </div>
        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            <!-- Example Article Card 1 -->
            <div class="hover-card rounded-xl bg-white shadow-sm border border-gray-200 overflow-hidden transform transition-transform duration-200 hover:scale-105">
                <img src="https://images.unsplash.com/photo-1532938911079-cd4f063ce086?auto=format&fit=crop&w=400&h=200&q=80" alt="Article Image" class="w-full h-40 object-cover">
                <div class="p-4">
                    <h4 class="text-lg font-semibold text-gray-900 mb-2">Manfaat Tidur Cukup untuk Kesehatan Jantung</h4>
                    <p class="text-sm text-gray-600 mb-3 line-clamp-2">Tidur yang berkualitas sangat penting untuk menjaga kesehatan jantung Anda. Kurang tidur dapat meningkatkan risiko penyakit jantung...</p>
                    <a href="#" class="inline-flex items-center text-emerald-600 hover:text-emerald-700 text-sm font-medium">
                        Baca Selengkapnya
                        <svg class="ml-1 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </div>
            </div>
            <!-- Example Article Card 2 -->
            <div class="hover-card rounded-xl bg-white shadow-sm border border-gray-200 overflow-hidden transform transition-transform duration-200 hover:scale-105">
                <img src="https://images.unsplash.com/photo-1505751172876-fa1923c58568?auto=format&fit=crop&w=400&h=200&q=80" alt="Article Image" class="w-full h-40 object-cover">
                <div class="p-4">
                    <h4 class="text-lg font-semibold text-gray-900 mb-2">Pentingnya Vaksinasi untuk Anak-anak</h4>
                    <p class="text-sm text-gray-600 mb-3 line-clamp-2">Vaksinasi adalah langkah krusial dalam melindungi anak-anak dari berbagai penyakit menular berbahaya. Memahami jadwal dan jenis vaksin...</p>
                    <a href="#" class="inline-flex items-center text-emerald-600 hover:text-emerald-700 text-sm font-medium">
                        Baca Selengkapnya
                        <svg class="ml-1 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </div>
            </div>
            <!-- Example Article Card 3 -->
            <div class="hover-card rounded-xl bg-white shadow-sm border border-gray-200 overflow-hidden transform transition-transform duration-200 hover:scale-105">
                <img src="https://images.unsplash.com/photo-1576091160550-fd423667966d?auto=format&fit=crop&w=400&h=200&q=80" alt="Article Image" class="w-full h-40 object-cover">
                <div class="p-4">
                    <h4 class="text-lg font-semibold text-gray-900 mb-2">Tips Menjaga Kesehatan Mental di Era Digital</h4>
                    <p class="text-sm text-gray-600 mb-3 line-clamp-2">Di tengah hiruk pikuk dunia digital, menjaga kesehatan mental menjadi semakin penting. Pelajari cara-cara efektif untuk mengelola stres...</p>
                    <a href="#" class="inline-flex items-center text-emerald-600 hover:text-emerald-700 text-sm font-medium">
                        Baca Selengkapnya
                        <svg class="ml-1 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section (New Feature) -->
    <section class="space-y-4">
        <h3 class="text-2xl font-bold text-gray-900 text-center">Apa Kata Pasien Kami?</h3>
        <div class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            <!-- Testimonial Card 1 -->
            <div class="hover-card rounded-xl bg-white p-6 shadow-sm border border-gray-200 transform transition-transform duration-200 hover:scale-105">
                <div class="flex items-center mb-4">
                    <img src="https://randomuser.me/api/portraits/women/68.jpg" alt="Client Photo" class="h-12 w-12 rounded-full object-cover mr-4">
                    <div>
                        <p class="font-semibold text-gray-900">Siti Aminah</p>
                        <p class="text-sm text-gray-600">Pasien Dr. Abdul Aziz</p>
                    </div>
                </div>
                <p class="text-gray-700 italic">"Pelayanan di NaturaMedika sangat memuaskan. Dokter Abdul Aziz sangat ramah dan penjelasannya mudah dimengerti. Saya merasa sangat terbantu!"</p>
            </div>
            <!-- Testimonial Card 2 -->
            <div class="hover-card rounded-xl bg-white p-6 shadow-sm border border-gray-200 transform transition-transform duration-200 hover:scale-105">
                <div class="flex items-center mb-4">
                    <img src="https://randomuser.me/api/portraits/men/44.jpg" alt="Client Photo" class="h-12 w-12 rounded-full object-cover mr-4">
                    <div>
                        <p class="font-semibold text-gray-900">Budi Santoso</p>
                        <p class="text-sm text-gray-600">Pasien Dr. Ahmad Rizwan</p>
                    </div>
                </div>
                <p class="text-gray-700 italic">"Saya sangat merekomendasikan NaturaMedika. Proses konsultasi online sangat mudah dan cepat. Dokter Ahmad Rizwan memberikan solusi yang tepat."</p>
            </div>
            <!-- Testimonial Card 3 -->
            <div class="hover-card rounded-xl bg-white p-6 shadow-sm border border-gray-200 transform transition-transform duration-200 hover:scale-105">
                <div class="flex items-center mb-4">
                    <img src="https://randomuser.me/api/portraits/women/79.jpg" alt="Client Photo" class="h-12 w-12 rounded-full object-cover mr-4">
                    <div>
                        <p class="font-semibold text-gray-900">Dewi Lestari</p>
                        <p class="text-sm text-gray-600">Pasien Dr. Farel Mobile</p>
                    </div>
                </div>
                <p class="text-gray-700 italic">"Anak saya merasa nyaman berkonsultasi dengan Dr. Farel. Beliau sangat sabar dan profesional. Terima kasih NaturaMedika!"</p>
            </div>
        </div>
    </section>

</main>
</div>

<script>
// Sidebar functionality
const sidebar = document.getElementById('sidebar');
const overlay = document.getElementById('overlay');
const openSidebar = document.getElementById('openSidebar');
const closeSidebar = document.getElementById('closeSidebar');

// Pastikan elemen sidebar dan overlay ada sebelum menambahkan event listener
if (sidebar && overlay && openSidebar && closeSidebar) {
    function showSidebar() {
        sidebar.classList.remove('-translate-x-full');
        overlay.classList.remove('opacity-0', 'pointer-events-none');
        document.body.classList.add('overflow-hidden');
    }

    function hideSidebar() {
        sidebar.classList.add('-translate-x-full');
        overlay.classList.add('opacity-0', 'pointer-events-none');
        document.body.classList.remove('overflow-hidden');
    }

    openSidebar.addEventListener('click', showSidebar);
    closeSidebar.addEventListener('click', hideSidebar);
    overlay.addEventListener('click', hideSidebar);

    // Close sidebar on escape key
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !sidebar.classList.contains('-translate-x-full')) {
            hideSidebar();
        }
    });
}


// Update current time
function updateCurrentTime() {
  const now = new Date();
  const timeString = now.toLocaleTimeString('id-ID', { 
    hour: '2-digit', 
    minute: '2-digit',
    hour12: false 
  });
  const timeElement = document.getElementById('currentTime');
  if (timeElement) {
    timeElement.textContent = timeString;
  }
}

// Initialize
document.addEventListener('DOMContentLoaded', () => {
  updateCurrentTime();
  setInterval(updateCurrentTime, 1000); // Update every second
});

// Handle window resize
window.addEventListener('resize', () => {
  if (window.innerWidth >= 1024) { // lg breakpoint
    // Pastikan sidebar dan overlay ada sebelum mencoba menyembunyikannya
    const sidebarElement = document.getElementById('sidebar');
    const overlayElement = document.getElementById('overlay');
    if (sidebarElement && overlayElement) {
        sidebarElement.classList.add('-translate-x-full');
        overlayElement.classList.add('opacity-0', 'pointer-events-none');
        document.body.classList.remove('overflow-hidden');
    }
  }
});
</script>

</body>
</html>
@endsection
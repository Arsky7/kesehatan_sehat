<?php
// Data dokter - bisa diganti dengan fetch dari database
$doctorId = $_GET['id'] ?? 'siti';

$doctors = [
    'siti' => [
        'id' => 'siti',
        'name' => 'dr. Siti Aminah, Sp.A',
        'specialization' => 'Spesialis Anak',
        'experience' => '12 tahun',
        'rating' => 4.9,
        'reviews' => 125,
        'patients' => 2340,
        'photo' => 'https://images.unsplash.com/photo-1559839734-2b71ea197ec2?w=400&h=400&fit=crop&crop=face',
        'status' => 'Tersedia',
        'schedule' => [
            'Senin' => '08:00 - 12:00',
            'Rabu' => '08:00 - 12:00',
            'Jumat' => '14:00 - 18:00'
        ],
        'education' => [
            'S1 Kedokteran - Universitas Indonesia (2008)',
            'Spesialis Anak - RSUP Dr. Cipto Mangunkusumo (2012)',
            'Fellowship Pediatric Cardiology - National Heart Institute (2014)'
        ],
        'about' => 'Dr. Siti Aminah adalah dokter spesialis anak berpengalaman dengan fokus pada kesehatan bayi dan anak-anak. Beliau memiliki keahlian khusus dalam menangani penyakit jantung anak dan gangguan tumbuh kembang.',
        'services' => [
            'Konsultasi Kesehatan Anak',
            'Imunisasi Lengkap',
            'Pemeriksaan Tumbuh Kembang',
            'Penanganan Penyakit Jantung Anak',
            'Konsultasi Gizi Anak'
        ],
        'achievements' => [
            'Best Pediatrician Award 2023',
            'Certified Pediatric Cardiologist',
            'Member of Indonesian Pediatric Society',
            '500+ Successful Heart Surgery Consultations'
        ],
        'price' => 'Rp 150.000'
    ],
    'budi' => [
        'id' => 'budi',
        'name' => 'dr. Budi Santoso, Sp.JP',
        'specialization' => 'Spesialis Jantung',
        'experience' => '15 tahun',
        'rating' => 4.8,
        'reviews' => 89,
        'patients' => 1890,
        'photo' => 'https://images.unsplash.com/photo-1582750433449-648ed127bb54?w=400&h=400&fit=crop&crop=face',
        'status' => 'Sibuk',
        'schedule' => [
            'Selasa' => '09:00 - 13:00',
            'Kamis' => '09:00 - 13:00',
            'Sabtu' => '08:00 - 12:00'
        ],
        'education' => [
            'S1 Kedokteran - Universitas Gadjah Mada (2005)',
            'Spesialis Jantung - RSUP Dr. Sardjito (2009)',
            'Fellowship Interventional Cardiology - Mount Sinai Hospital (2011)'
        ],
        'about' => 'Dr. Budi Santoso adalah ahli jantung terkemuka dengan spesialisasi dalam kardiologi intervensi. Beliau berpengalaman menangani berbagai penyakit jantung kompleks dan prosedur kateterisasi jantung.',
        'services' => [
            'Konsultasi Penyakit Jantung',
            'EKG dan Echocardiografi',
            'Kateterisasi Jantung',
            'Pemasangan Ring Jantung',
            'Rehabilitasi Jantung'
        ],
        'achievements' => [
            'Outstanding Cardiologist 2022',
            'Interventional Cardiology Specialist',
            'Published 25+ Medical Research Papers',
            '1000+ Successful Heart Procedures'
        ],
        'price' => 'Rp 200.000'
    ],
    'rina' => [
        'id' => 'rina',
        'name' => 'dr. Rina Kartika, Sp.KK',
        'specialization' => 'Spesialis Kulit',
        'experience' => '8 tahun',
        'rating' => 4.7,
        'reviews' => 67,
        'patients' => 1560,
        'photo' => 'https://images.unsplash.com/photo-1612349317150-e413f6a5b16d?w=400&h=400&fit=crop&crop=face',
        'status' => 'Tersedia',
        'schedule' => [
            'Jumat' => '10:00 - 14:00',
            'Sabtu' => '09:00 - 13:00'
        ],
        'education' => [
            'S1 Kedokteran - Universitas Padjadjaran (2012)',
            'Spesialis Kulit - RSUP Dr. Hasan Sadikin (2016)',
            'Fellowship Dermatopathology - Singapore General Hospital (2018)'
        ],
        'about' => 'Dr. Rina Kartika adalah dokter spesialis kulit dan kelamin yang berpengalaman dalam menangani berbagai masalah kulit, dari yang ringan hingga kompleks. Beliau juga ahli dalam prosedur kosmetik dermatologi.',
        'services' => [
            'Konsultasi Penyakit Kulit',
            'Perawatan Jerawat',
            'Terapi Laser',
            'Chemical Peeling',
            'Konsultasi Anti-Aging'
        ],
        'achievements' => [
            'Best Dermatologist Rising Star 2021',
            'Certified Aesthetic Medicine',
            'Active in Dermatology Research',
            '300+ Successful Cosmetic Procedures'
        ],
        'price' => 'Rp 175.000'
    ]
];

$doctor = $doctors[$doctorId] ?? $doctors['siti'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Detail Dokter - <?= $doctor['name'] ?> | NaturaMedika</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            emerald: {
              50: '#ecfdf5',
              100: '#d1fae5',
              200: '#a7f3d0',
              300: '#6ee7b7',
              400: '#34d399',
              500: '#10b981',
              600: '#059669',
              700: '#047857',
              800: '#065f46',
              900: '#064e3b'
            }
          }
        }
      }
    }
  </script>
  <style>
    /* Custom styles untuk transisi yang smooth */
    .sidebar-transition {
      transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    /* Active link styling */
    .active-link {
      @apply bg-emerald-100 text-emerald-700 border-r-4 border-emerald-600 font-semibold;
    }
    
    /* Hover effects yang lebih smooth */
    .hover-card {
      transition: all 0.3s ease;
    }
    
    .hover-card:hover {
      transform: translateY(-2px);
      box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    }
    
    /* Custom scrollbar */
    .custom-scrollbar {
      scrollbar-width: thin;
      scrollbar-color: #10b981 #f3f4f6;
    }
    
    .custom-scrollbar::-webkit-scrollbar {
      width: 6px;
    }
    
    .custom-scrollbar::-webkit-scrollbar-track {
      background: #f3f4f6;
    }
    
    .custom-scrollbar::-webkit-scrollbar-thumb {
      background: #10b981;
      border-radius: 3px;
    }

    /* Modal styles */
    .modal {
      backdrop-filter: blur(8px);
    }
    
    .modal-enter {
      animation: modalEnter 0.3s ease-out;
    }
    
    @keyframes modalEnter {
      from {
        opacity: 0;
        transform: scale(0.9) translateY(-10px);
      }
      to {
        opacity: 1;
        transform: scale(1) translateY(0);
      }
    }

    /* Tab styles */
    .tab-active {
      @apply border-emerald-600 text-emerald-600;
    }

    /* Rating stars */
    .star-filled {
      color: #fbbf24;
    }
  </style>
</head>
<body class="bg-gray-50 font-inter">

<!-- Sidebar -->
<aside id="sidebar" class="fixed left-0 top-0 z-50 h-screen w-64 transform bg-white shadow-xl sidebar-transition -translate-x-full lg:translate-x-0">
  <!-- Header Sidebar -->
  <div class="flex h-16 items-center justify-between border-b border-gray-200 px-4">
    <div class="flex items-center space-x-2">
      <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-600">
        <span class="text-lg">🌿</span>
      </div>
      <h1 class="text-xl font-bold text-emerald-700">NaturaMedika</h1>
    </div>
    <button id="closeSidebar" class="rounded-lg p-2 text-gray-400 hover:bg-gray-100 hover:text-gray-600 lg:hidden">
      <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
      </svg>
    </button>
  </div>

  <!-- Navigation Menu -->
  <nav class="flex-1 space-y-1 px-3 py-4 custom-scrollbar overflow-y-auto">
    <a href="dashboard.php" class="sidebar-link group flex items-center rounded-lg px-3 py-3 text-sm font-medium text-gray-700 hover:bg-emerald-50 hover:text-emerald-700 transition-all duration-200" data-page="dashboard.php">
      <svg class="mr-3 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
      </svg>
      Dashboard
    </a>
    
    <a href="list-dokter.php" class="sidebar-link group flex items-center rounded-lg px-3 py-3 text-sm font-medium text-gray-700 hover:bg-emerald-50 hover:text-emerald-700 transition-all duration-200 active-link" data-page="list-dokter.php">
      <svg class="mr-3 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
      </svg>
      Layanan Dokter
    </a>
    
    <a href="artikel.php" class="sidebar-link group flex items-center rounded-lg px-3 py-3 text-sm font-medium text-gray-700 hover:bg-emerald-50 hover:text-emerald-700 transition-all duration-200" data-page="artikel.php">
      <svg class="mr-3 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
      </svg>
      Artikel Kesehatan
    </a>
  </nav>

  <!-- Footer Sidebar -->
  <div class="border-t border-gray-200 p-4">
    <a href="login.php" class="flex w-full items-center justify-center rounded-lg bg-emerald-600 px-4 py-3 text-sm font-medium text-white hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 transition-colors duration-200">
      <svg class="mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
      </svg>
      Logout
    </a>
  </div>
</aside>

<!-- Overlay untuk mobile -->
<div id="overlay" class="fixed inset-0 z-40 bg-black bg-opacity-50 transition-opacity duration-300 opacity-0 pointer-events-none lg:hidden"></div>

<!-- Main Content -->
<div class="lg:ml-64">
  <!-- Header -->
  <header class="sticky top-0 z-30 border-b border-gray-200 bg-white/95 backdrop-blur">
    <div class="flex h-16 items-center justify-between px-4 sm:px-6">
      <div class="flex items-center">
        <button id="openSidebar" class="rounded-lg p-2 text-gray-600 hover:bg-gray-100 hover:text-emerald-600 lg:hidden">
          <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
          </svg>
        </button>
        <div class="ml-2 lg:ml-0 flex items-center space-x-2">
          <a href="list-dokter.php" class="text-gray-400 hover:text-emerald-600 transition-colors">
            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
          </a>
          <h1 class="text-xl font-bold text-gray-900">Detail Dokter</h1>
        </div>
      </div>
      
      <div class="flex items-center space-x-3">
        <?php if($doctor['status'] == 'Tersedia'): ?>
        <button onclick="showBookingModal()" class="inline-flex items-center rounded-lg bg-emerald-600 px-4 py-2 text-sm font-medium text-white hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-2 transition-colors duration-200">
          <svg class="mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3a1 1 0 012-2h4a1 1 0 012 2v4m3 0V5a2 2 0 00-2-2H9a2 2 0 00-2 2v2m3 0h4l-4 4m0 0l4 4m-4-4H8m8 0v4a2 2 0 01-2 2H9a2 2 0 01-2-2v-4" />
          </svg>
          Buat Janji
        </button>
        <?php else: ?>
        <span class="inline-flex items-center rounded-lg bg-gray-400 px-4 py-2 text-sm font-medium text-white cursor-not-allowed">
          <svg class="mr-2 h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
          </svg>
          Sedang Sibuk
        </span>
        <?php endif; ?>
      </div>
    </div>
  </header>

  <!-- Main Content Area -->
  <main class="custom-scrollbar p-4 sm:p-6 space-y-6">
    <!-- Doctor Profile Header -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-hidden">
      <div class="bg-gradient-to-r from-emerald-600 to-emerald-700 px-6 py-8">
        <div class="flex flex-col md:flex-row md:items-center md:space-x-6">
          <div class="flex-shrink-0 mx-auto md:mx-0 mb-4 md:mb-0">
            <img src="<?= $doctor['photo'] ?>" 
                 alt="<?= $doctor['name'] ?>" 
                 class="h-32 w-32 rounded-full object-cover border-4 border-white shadow-lg">
          </div>
          <div class="text-center md:text-left text-white">
            <h1 class="text-3xl font-bold mb-2"><?= $doctor['name'] ?></h1>
            <div class="flex flex-col md:flex-row md:items-center md:space-x-4 space-y-2 md:space-y-0">
              <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-white/20 backdrop-blur">
                <?= $doctor['specialization'] ?>
              </span>
              <span class="text-emerald-200"><?= $doctor['experience'] ?> Pengalaman</span>
            </div>
            <div class="mt-3 flex items-center justify-center md:justify-start space-x-4">
              <div class="flex items-center">
                <div class="flex items-center space-x-1">
                  <?php for($i = 1; $i <= 5; $i++): ?>
                  <svg class="h-4 w-4 <?= $i <= floor($doctor['rating']) ? 'text-yellow-400' : 'text-gray-300' ?>" fill="currentColor" viewBox="0 0 20 20">
                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                  </svg>
                  <?php endfor; ?>
                </div>
                <span class="ml-2 text-sm"><?= $doctor['rating'] ?> (<?= $doctor['reviews'] ?> review)</span>
              </div>
              <span class="text-emerald-200">•</span>
              <span class="text-sm"><?= number_format($doctor['patients']) ?> Pasien</span>
            </div>
          </div>
        </div>
      </div>
      
      <!-- Quick Stats -->
      <div class="px-6 py-4 bg-gray-50 border-t">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
          <div class="text-center">
            <div class="text-2xl font-bold text-emerald-600"><?= $doctor['rating'] ?></div>
            <div class="text-xs text-gray-600">Rating</div>
          </div>
          <div class="text-center">
            <div class="text-2xl font-bold text-emerald-600"><?= $doctor['reviews'] ?></div>
            <div class="text-xs text-gray-600">Reviews</div>
          </div>
          <div class="text-center">
            <div class="text-2xl font-bold text-emerald-600"><?= number_format($doctor['patients']) ?></div>
            <div class="text-xs text-gray-600">Pasien</div>
          </div>
          <div class="text-center">
            <div class="text-2xl font-bold text-emerald-600"><?= $doctor['price'] ?></div>
            <div class="text-xs text-gray-600">Konsultasi</div>
          </div>
        </div>
      </div>
    </div>

    <!-- Status and Quick Info -->
    <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
      <div class="hover-card bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <div class="flex items-center space-x-3">
          <div class="flex h-12 w-12 items-center justify-center rounded-lg <?= $doctor['status'] == 'Tersedia' ? 'bg-green-100' : 'bg-yellow-100' ?>">
            <?php if($doctor['status'] == 'Tersedia'): ?>
            <svg class="h-6 w-6 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <?php else: ?>
            <svg class="h-6 w-6 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <?php endif; ?>
          </div>
          <div>
            <h3 class="font-semibold text-gray-900">Status Dokter</h3>
            <p class="text-sm <?= $doctor['status'] == 'Tersedia' ? 'text-green-600' : 'text-yellow-600' ?>"><?= $doctor['status'] ?></p>
          </div>
        </div>
      </div>

      <div class="hover-card bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <div class="flex items-center space-x-3">
          <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-blue-100">
            <svg class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1" />
            </svg>
          </div>
          <div>
            <h3 class="font-semibold text-gray-900">Biaya Konsultasi</h3>
            <p class="text-sm text-blue-600"><?= $doctor['price'] ?></p>
          </div>
        </div>
      </div>

      <div class="hover-card bg-white rounded-xl shadow-sm border border-gray-200 p-6 md:col-span-2 xl:col-span-1">
        <div class="flex items-center space-x-3">
          <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-purple-100">
            <svg class="h-6 w-6 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
          </div>
          <div>
            <h3 class="font-semibold text-gray-900">Jadwal Terdekat</h3>
            <p class="text-sm text-purple-600">
              <?= array_key_first($doctor['schedule']) . ', ' . reset($doctor['schedule']) ?>
            </p>
          </div>
        </div>
      </div>
    </div>

    <!-- Tab Navigation -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
      <div class="border-b border-gray-200">
        <nav class="flex space-x-8 px-6" aria-label="Tabs">
          <button onclick="showTab('about')" class="tab-btn border-b-2 py-4 px-1 text-sm font-medium border-emerald-600 text-emerald-600" data-tab="about">
            Tentang Dokter
          </button>
          <button onclick="showTab('schedule')" class="tab-btn border-b-2 border-transparent py-4 px-1 text-sm font-medium text-gray-500 hover:text-gray-700 hover:border-gray-300" data-tab="schedule">
            Jadwal Praktik
          </button>
          <button onclick="showTab('services')" class="tab-btn border-b-2 border-transparent py-4 px-1 text-sm font-medium text-gray-500 hover:text-gray-700 hover:border-gray-300" data-tab="services">
            Layanan
          </button>
          <button onclick="showTab('education')" class="tab-btn border-b-2 border-transparent py-4 px-1 text-sm font-medium text-gray-500 hover:text-gray-700 hover:border-gray-300" data-tab="education">
            Pendidikan
          </button>
          <button onclick="showTab('achievements')" class="tab-btn border-b-2 border-transparent py-4 px-1 text-sm font-medium text-gray-500 hover:text-gray-700 hover:border-gray-300" data-tab="achievements">
            Prestasi
          </button>
        </nav>
      </div>

      <!-- Tab Contents -->
      <div class="p-6">
        <!-- About Tab -->
        <div id="about-tab" class="tab-content">
          <div class="prose max-w-none">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Tentang <?= $doctor['name'] ?></h3>
            <p class="text-gray-700 leading-relaxed"><?= $doctor['about'] ?></p>
            
            <div class="mt-6 grid gap-4 md:grid-cols-2">
              <div class="bg-emerald-50 rounded-lg p-4">
                <h4 class="font-semibold text-emerald-900 mb-2">Spesialisasi</h4>
                <p class="text-emerald-700"><?= $doctor['specialization'] ?></p>
              </div>
              <div class="bg-blue-50 rounded-lg p-4">
                <h4 class="font-semibold text-blue-900 mb-2">Pengalaman</h4>
                <p class="text-blue-700"><?= $doctor['experience'] ?></p>
              </div>
            </div>
          </div>
        </div>

        <!-- Schedule Tab -->
        <div id="schedule-tab" class="tab-content hidden">
          <h3 class="text-lg font-semibold text-gray-900 mb-4">Jadwal Praktik</h3>
          <div class="space-y-3">
            <?php foreach($doctor['schedule'] as $day => $time): ?>
            <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
              <div class="flex items-center space-x-3">
                <div class="w-2 h-2 bg-emerald-500 rounded-full"></div>
                <span class="font-medium text-gray-900"><?= $day ?></span>
              </div>
              <span class="text-emerald-600 font-semibold"><?= $time ?></span>
            </div>
            <?php endforeach; ?>
          </div>
          <div class="mt-4 p-4 bg-yellow-50 rounded-lg">
            <div class="flex items-center space-x-2">
              <svg class="h-5 w-5 text-yellow-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.684-.833-2.464 0L3.34 16.5c-.77.833.192 2.5 1.732 2.5z" />
              </svg>
              <p class="text-yellow-800 text-sm">Jadwal dapat berubah sewaktu-waktu. Mohon konfirmasi sebelum berkunjung.</p>
            </div>
          </div>
        </div>

        <!-- Services Tab -->
        <div id="services-tab" class="tab-content hidden">
          <h3 class="text-lg font-semibold text-gray-900 mb-4">Layanan Yang Tersedia</h3>
          <div class="grid gap-4 md:grid-cols-2">
            <?php foreach($doctor['services'] as $service): ?>
            <div class="flex items-center space-x-3 p-3 bg-gray-50 rounded-lg">
              <div class="flex-shrink-0">
                <svg class="h-5 w-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
              </div>
              <span class="text-gray-700"><?= $service ?></span>
            </div>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- Education Tab -->
        <div id="education-tab" class="tab-content hidden">
          <h3 class="text-lg font-semibold text-gray-900 mb-4">Riwayat Pendidikan</h3>
          <div class="space-y-4">
            <?php foreach($doctor['education'] as $education): ?>
            <div class="flex items-start space-x-3">
              <div class="flex-shrink-0 mt-1">
                <div class="w-3 h-3 bg-emerald-500 rounded-full"></div>
              </div>
              <div class="flex-1">
                <p class="text-gray-700"><?= $education ?></p>
              </div>
            </div>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- Achievements Tab -->
        <div id="achievements-tab" class="tab-content hidden">
          <h3 class="text-lg font-semibold text-gray-900 mb-4">Prestasi & Sertifikasi</h3>
          <div class="grid gap-4 md:grid-cols-2">
            <?php foreach($doctor['achievements'] as $achievement): ?>
            <div class="flex items-center space-x-3 p-4 bg-gradient-to-r from-emerald-50 to-blue-50 rounded-lg">
              <div class="flex-shrink-0">
                <svg class="h-6 w-6 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                </svg>
              </div>
              <span class="text-gray-700 font-medium"><?= $achievement ?></span>
            </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>
  </main>
</div>

<!-- Booking Modal -->
<div id="bookingModal" class="fixed inset-0 z-50 hidden overflow-y-auto modal">
  <div class="flex items-center justify-center min-h-screen px-4">
    <div class="fixed inset-0 bg-black bg-opacity-50 transition-opacity" onclick="closeBookingModal()"></div>
    
    <div class="bg-white rounded-xl shadow-2xl max-w-lg w-full modal-enter relative">
      <div class="flex items-center justify-between p-6 border-b border-gray-200">
        <h3 class="text-lg font-semibold text-gray-900">Buat Janji dengan <?= $doctor['name'] ?></h3>
        <button onclick="closeBookingModal()" class="text-gray-400 hover:text-gray-600">
          <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>
      
      <div class="p-6 space-y-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Pilih Tanggal</label>
          <input type="date" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500">
        </div>
        
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Pilih Waktu</label>
          <select class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500">
            <option>Pilih waktu tersedia</option>
            <option>08:00 - 08:30</option>
            <option>08:30 - 09:00</option>
            <option>09:00 - 09:30</option>
            <option>09:30 - 10:00</option>
          </select>
        </div>
        
        <div>
          <label class="block text-sm font-medium text-gray-700 mb-2">Keluhan/Catatan</label>
          <textarea rows="3" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-emerald-500 focus:border-emerald-500" placeholder="Jelaskan keluhan atau catatan khusus..."></textarea>
        </div>
        
        <div class="bg-gray-50 rounded-lg p-4">
          <div class="flex justify-between items-center">
            <span class="text-gray-700">Biaya Konsultasi:</span>
            <span class="text-lg font-semibold text-emerald-600"><?= $doctor['price'] ?></span>
          </div>
        </div>
      </div>
      
      <div class="flex items-center justify-end space-x-3 p-6 border-t border-gray-200">
        <button onclick="closeBookingModal()" class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200">
          Batal
        </button>
        <button class="px-4 py-2 text-sm font-medium text-white bg-emerald-600 rounded-lg hover:bg-emerald-700">
          Konfirmasi Janji
        </button>
      </div>
    </div>
  </div>
</div>

<script>
// Sidebar functionality
const sidebar = document.getElementById('sidebar');
const overlay = document.getElementById('overlay');
const openSidebar = document.getElementById('openSidebar');
const closeSidebar = document.getElementById('closeSidebar');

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

// Handle window resize
window.addEventListener('resize', () => {
  if (window.innerWidth >= 1024) { // lg breakpoint
    hideSidebar();
  }
});

// Tab functionality
function showTab(tabName) {
  // Hide all tab contents
  document.querySelectorAll('.tab-content').forEach(tab => {
    tab.classList.add('hidden');
  });
  
  // Remove active class from all tab buttons
  document.querySelectorAll('.tab-btn').forEach(btn => {
    btn.classList.remove('border-emerald-600', 'text-emerald-600');
    btn.classList.add('border-transparent', 'text-gray-500');
  });
  
  // Show selected tab content
  document.getElementById(tabName + '-tab').classList.remove('hidden');
  
  // Add active class to selected tab button
  const activeBtn = document.querySelector(`[data-tab="${tabName}"]`);
  activeBtn.classList.remove('border-transparent', 'text-gray-500');
  activeBtn.classList.add('border-emerald-600', 'text-emerald-600');
}

// Booking Modal Functions
function showBookingModal() {
  document.getElementById('bookingModal').classList.remove('hidden');
  document.body.classList.add('overflow-hidden');
}

function closeBookingModal() {
  document.getElementById('bookingModal').classList.add('hidden');
  document.body.classList.remove('overflow-hidden');
}

// Close modals on escape key
document.addEventListener('keydown', (e) => {
  if (e.key === 'Escape') {
    closeBookingModal();
  }
});

// Active link highlighting
function setActiveLink() {
  const sidebarLinks = document.querySelectorAll('.sidebar-link');
  
  sidebarLinks.forEach(link => {
    const linkPage = link.getAttribute('data-page');
    link.classList.remove('active-link');
    
    if (linkPage === 'list-dokter.php') {
      link.classList.add('active-link');
    }
  });
}

// Initialize
document.addEventListener('DOMContentLoaded', () => {
  setActiveLink();
  showTab('about'); // Show about tab by default
});
</script>

</body>
</html>
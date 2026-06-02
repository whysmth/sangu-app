<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sangu App - Pencatat Keuangan Pribadi</title>
    <meta name="description" content="Aplikasi pencatat keuangan pribadi untuk mengelola pemasukan dan pengeluaran dengan mudah">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Font Google -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>
<body class="bg-gray-50">

    <!-- Navbar -->
    <nav class="bg-white shadow-sm fixed w-full top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <div class="flex items-center">
                    <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center mr-2">
                        <i class="fas fa-coins text-white text-sm"></i>
                    </div>
                    <span class="text-xl font-bold text-indigo-600">Sangu</span>
                    <span class="text-xl font-bold text-gray-800">App</span>
                </div>
                <div class="hidden md:flex items-center space-x-4">
                    <a href="{{ route('login') }}" class="text-gray-600 hover:text-gray-900 px-3 py-2 rounded-md text-sm font-medium">Login</a>
                    <a href="{{ route('register') }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-indigo-700 transition">
                        Daftar Gratis
                    </a>
                </div>
                <!-- Mobile menu button -->
                <div class="md:hidden">
                    <button id="mobile-menu-button" class="text-gray-600 hover:text-gray-900">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <!-- Mobile menu -->
    <div id="mobile-menu" class="hidden md:hidden bg-white shadow-lg fixed w-full top-16 z-40">
        <div class="px-4 py-2 space-y-2">
            <a href="{{ route('login') }}" class="block text-gray-600 hover:text-gray-900 px-3 py-2 rounded-md text-base font-medium">Login</a>
            <a href="{{ route('register') }}" class="block bg-indigo-600 text-white px-3 py-2 rounded-lg text-base font-medium text-center hover:bg-indigo-700 transition">
                Daftar Gratis
            </a>
        </div>
    </div>

    <!-- Hero Section -->
    <section class="pt-24 pb-12 md:pt-32 md:pb-20 bg-gradient-to-br from-indigo-50 to-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h1 class="text-4xl md:text-6xl font-bold text-gray-900 mb-4">
                    Kelola Keuangan Pribadi
                    <span class="text-indigo-600">Lebih Mudah</span>
                </h1>
                <p class="text-xl text-gray-600 mb-8 max-w-2xl mx-auto">
                    Catat pemasukan dan pengeluaran, transfer antar dompet, dan lihat analisa keuangan dengan grafik yang menarik.
                </p>
                
                <!-- Tombol CTA yang lebih besar dan jelas -->
                <div class="flex flex-col sm:flex-row justify-center gap-4">
                    <a href="{{ route('register') }}" class="bg-indigo-600 text-white px-8 py-3 rounded-lg font-semibold text-lg hover:bg-indigo-700 transition transform hover:scale-105">
                        🚀 Mulai Gratis
                    </a>
                    <a href="{{ route('login') }}" class="bg-white text-indigo-600 border-2 border-indigo-600 px-8 py-3 rounded-lg font-semibold text-lg hover:bg-indigo-50 transition">
                        🔐 Login
                    </a>
                </div>
                
                <p class="text-sm text-gray-500 mt-4">
                    Gratis selamanya • No credit card required • Akses dari mana saja
                </p>
            </div>
        </div>
    </section>

    <!-- Fitur Section -->
    <section id="fitur" class="py-12 md:py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Fitur Unggulan</h2>
                <p class="text-xl text-gray-600">Semua yang kamu butuhkan untuk mengelola keuangan</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center p-6 rounded-xl hover:shadow-lg transition">
                    <div class="w-16 h-16 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-wallet text-green-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Manajemen Dompet</h3>
                    <p class="text-gray-600">Kelola berbagai dompet seperti Tunai, Bank, dan E-Wallet dalam satu aplikasi.</p>
                </div>
                
                <div class="text-center p-6 rounded-xl hover:shadow-lg transition">
                    <div class="w-16 h-16 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-exchange-alt text-blue-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Transfer Antar Dompet</h3>
                    <p class="text-gray-600">Catat perpindahan uang antar dompet seperti tarik tunai atau topup e-wallet.</p>
                </div>
                
                <div class="text-center p-6 rounded-xl hover:shadow-lg transition">
                    <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-chart-pie text-purple-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Analisa & Grafik</h3>
                    <p class="text-gray-600">Lihat grafik pengeluaran per kategori dan tren keuangan bulanan.</p>
                </div>
                
                <div class="text-center p-6 rounded-xl hover:shadow-lg transition">
                    <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-chart-line text-red-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Laporan Lengkap</h3>
                    <p class="text-gray-600">Filter laporan berdasarkan periode dan lihat detail per kategori.</p>
                </div>
                
                <div class="text-center p-6 rounded-xl hover:shadow-lg transition">
                    <div class="w-16 h-16 bg-yellow-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-tags text-yellow-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Kategori Kustom</h3>
                    <p class="text-gray-600">Buat kategori pemasukan dan pengeluaran sesuai kebutuhan.</p>
                </div>
                
                <div class="text-center p-6 rounded-xl hover:shadow-lg transition">
                    <div class="w-16 h-16 bg-indigo-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-mobile-alt text-indigo-600 text-2xl"></i>
                    </div>
                    <h3 class="text-xl font-bold mb-2">Responsive Mobile</h3>
                    <p class="text-gray-600">Akses aplikasi dari smartphone dengan tampilan yang nyaman.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistik Section -->
    <section class="py-12 md:py-20 bg-indigo-600 text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center">
                <div>
                    <div class="text-4xl md:text-5xl font-bold mb-2">100%</div>
                    <p class="text-indigo-200">Gratis Selamanya</p>
                </div>
                <div>
                    <div class="text-4xl md:text-5xl font-bold mb-2">Mudah</div>
                    <p class="text-indigo-200">Digunakan</p>
                </div>
                <div>
                    <div class="text-4xl md:text-5xl font-bold mb-2">Aman</div>
                    <p class="text-indigo-200">Data Privat</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-12 md:py-20">
        <div class="max-w-4xl mx-auto text-center px-4">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                Siap Mengatur Keuangan?
            </h2>
            <p class="text-xl text-gray-600 mb-8">
                Mulai catat pemasukan dan pengeluaran sekarang juga. Gratis!
            </p>
            <div class="flex flex-col sm:flex-row justify-center gap-4">
                <a href="{{ route('register') }}" class="bg-indigo-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-indigo-700 transition">
                    Daftar Sekarang
                </a>
                <a href="{{ route('login') }}" class="bg-gray-200 text-gray-800 px-8 py-3 rounded-lg font-semibold hover:bg-gray-300 transition">
                    Sudah punya akun? Login
                </a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-8">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <p>&copy; {{ date('Y') }} Sangu App. Pencatat Keuangan Pribadi.</p>
            <p class="text-gray-400 text-sm mt-2">Sangu = Uang Saku (Bahasa Jawa)</p>
        </div>
    </footer>

    <script>
        // Mobile menu toggle
        document.getElementById('mobile-menu-button').addEventListener('click', function() {
            let menu = document.getElementById('mobile-menu');
            menu.classList.toggle('hidden');
        });
    </script>
</body>
</html>
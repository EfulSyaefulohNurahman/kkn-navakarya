<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Analytics - Kader KKN Sampah Tuntas</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style> body { font-family: 'Plus Jakarta Sans', sans-serif; } </style>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col antialiased">

    <!-- Top Navigation Header -->
    <header class="bg-white border-b border-slate-200 sticky top-0 z-30 shadow-xs">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 sm:h-20">
                <!-- Logo & Title -->
                <div class="flex items-center gap-2 sm:gap-3 min-w-0">
                    <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-emerald-600 flex items-center justify-center text-white shadow-md shadow-emerald-200 shrink-0">
                        <i class="fa-solid fa-recycle text-xl sm:text-2xl"></i>
                    </div>
                    <div class="min-w-0">
                        <h1 class="text-xs sm:text-xl font-bold text-slate-900 leading-tight truncate">
                            Kader KKN <span class="hidden sm:inline">- Dashboard Analytics</span>
                        </h1>
                        <p class="text-[10px] sm:text-xs text-slate-500 font-medium hidden md:block">
                            Sistem Monitoring & Ringkasan Pengelolaan Sampah Desa
                        </p>
                    </div>
                </div>

                <!-- Navigasi & Logout (Responsif: Ikon di HP, Teks+Ikon di Laptop) -->
                <div class="flex items-center gap-1.5 sm:gap-3 shrink-0">
                    <a href="{{ route('dashboard') }}" class="px-2.5 sm:px-3 py-2 text-xs sm:text-sm font-bold rounded-xl bg-emerald-100 text-emerald-800 flex items-center gap-1">
                        <i class="fa-solid fa-chart-pie"></i> 
                        <span class="hidden sm:inline">Dashboard</span>
                    </a>
                    <a href="{{ route('waste.index') }}" class="px-2.5 sm:px-3 py-2 text-xs sm:text-sm font-bold rounded-xl text-slate-600 hover:bg-slate-100 flex items-center gap-1">
                        <i class="fa-solid fa-users"></i> 
                        <span class="hidden sm:inline">Data Warga</span>
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="px-2.5 sm:px-3 py-2 text-xs sm:text-sm font-bold rounded-xl text-rose-600 hover:bg-rose-50 flex items-center gap-1" title="Keluar Akun">
                            <i class="fa-solid fa-right-from-bracket"></i> 
                            <span class="hidden sm:inline">Logout</span>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 flex-1 w-full space-y-6">

        <!-- Stat Cards -->
        <section aria-label="Ringkasan Statistik">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4">
                <h2 class="text-xs sm:text-sm font-bold text-slate-800 uppercase tracking-wider flex items-center gap-2">
                    <i class="fa-solid fa-chart-pie text-emerald-600"></i> Ringkasan Rekapitulasi
                </h2>
                <div class="text-xs text-slate-500 bg-white px-3 py-1.5 rounded-lg border border-slate-200 flex items-center gap-1.5 self-start sm:self-auto shadow-xs">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span>Total Sampah: <strong>{{ number_format($summary['grand_total_kg'] ?? 0, 2, ',', '.') }}</strong> Kg</span>
                </div>
            </div>

            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
                <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200 shadow-xs relative overflow-hidden">
                    <span class="text-[11px] sm:text-xs font-semibold text-slate-500 uppercase">Organik</span>
                    <div class="text-xl sm:text-2xl lg:text-3xl font-extrabold text-emerald-700 mt-2 truncate">
                        {{ number_format($summary['total_organic_kg'] ?? 0, 2, ',', '.') }} <span class="text-xs font-semibold text-emerald-600">Kg</span>
                    </div>
                    <div class="absolute bottom-0 left-0 right-0 h-1 bg-emerald-500"></div>
                </div>

                <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200 shadow-xs relative overflow-hidden">
                    <span class="text-[11px] sm:text-xs font-semibold text-slate-500 uppercase">Anorganik</span>
                    <div class="text-xl sm:text-2xl lg:text-3xl font-extrabold text-amber-700 mt-2 truncate">
                        {{ number_format($summary['total_inorganic_kg'] ?? 0, 2, ',', '.') }} <span class="text-xs font-semibold text-amber-600">Kg</span>
                    </div>
                    <div class="absolute bottom-0 left-0 right-0 h-1 bg-amber-500"></div>
                </div>

                <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200 shadow-xs relative overflow-hidden">
                    <span class="text-[11px] sm:text-xs font-semibold text-slate-500 uppercase">Residu</span>
                    <div class="text-xl sm:text-2xl lg:text-3xl font-extrabold text-rose-700 mt-2 truncate">
                        {{ number_format($summary['total_residue_kg'] ?? 0, 2, ',', '.') }} <span class="text-xs font-semibold text-rose-600">Kg</span>
                    </div>
                    <div class="absolute bottom-0 left-0 right-0 h-1 bg-rose-500"></div>
                </div>

                <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200 shadow-xs relative overflow-hidden">
                    <span class="text-[11px] sm:text-xs font-semibold text-slate-500 uppercase">Warga / KK</span>
                    <div class="text-xl sm:text-2xl lg:text-3xl font-extrabold text-sky-800 mt-2 truncate">
                        {{ number_format($summary['total_residents'] ?? 0, 0, ',', '.') }} <span class="text-xs font-semibold text-sky-600">KK</span>
                    </div>
                    <div class="absolute bottom-0 left-0 right-0 h-1 bg-sky-500"></div>
                </div>
            </div>
        </section>

        <!-- Charts Section -->
        <section class="grid grid-cols-1 lg:grid-cols-3 gap-5">
            <div class="lg:col-span-2 bg-white rounded-2xl p-4 sm:p-5 border border-slate-200 shadow-xs">
                <h3 class="text-sm sm:text-base font-bold text-slate-900 mb-4 flex items-center gap-2">
                    <i class="fa-solid fa-chart-line text-emerald-600"></i> Tren Perkembangan Penimbangan
                </h3>
                <div class="h-64 sm:h-72 relative">
                    <canvas id="trendChart"></canvas>
                </div>
            </div>

            <div class="bg-white rounded-2xl p-4 sm:p-5 border border-slate-200 shadow-xs">
                <h3 class="text-sm sm:text-base font-bold text-slate-900 mb-4 flex items-center gap-2">
                    <i class="fa-solid fa-chart-donut text-emerald-600"></i> Komposisi Sampah
                </h3>
                <div class="h-60 sm:h-64 relative flex items-center justify-center">
                    <canvas id="compositionChart"></canvas>
                </div>
            </div>
        </section>

        <!-- Quick Route Banner -->
        <div class="bg-emerald-600 text-white rounded-2xl p-5 sm:p-6 flex flex-col sm:flex-row items-center justify-between gap-4 shadow-lg shadow-emerald-200 text-center sm:text-left">
            <div>
                <h4 class="text-base sm:text-lg font-bold">Ingin Mengelola & Catat Data Warga?</h4>
                <p class="text-xs text-emerald-100 mt-1">Masuk ke halaman Data Warga untuk melakukan entry, edit, cetak, atau export CSV.</p>
            </div>
            <a href="{{ route('waste.index') }}" class="w-full sm:w-auto px-5 py-2.5 bg-white text-emerald-700 font-bold text-sm rounded-xl hover:bg-emerald-50 transition-colors shrink-0 text-center">
                Buka Data Warga <i class="fa-solid fa-arrow-right ml-1"></i>
            </a>
        </div>

    </main>

    <footer class="bg-white border-t border-slate-200 py-4 text-center text-xs text-slate-400 mt-auto px-4">
        Aplikasi KKN Sampah Tuntas &copy; {{ date('Y') }} • Sistem Mandiri Pengelolaan Sampah Desa
    </footer>

    <script>
        const summaryData = {
            organic: {{ (float) ($summary['total_organic_kg'] ?? 0) }},
            inorganic: {{ (float) ($summary['total_inorganic_kg'] ?? 0) }},
            residue: {{ (float) ($summary['total_residue_kg'] ?? 0) }}
        };

        const recordsData = {!! json_encode($records) !!};

        document.addEventListener('DOMContentLoaded', () => {
            // 1. Doughnut Chart (Komposisi Sampah)
            new Chart(document.getElementById('compositionChart').getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: ['Organik', 'Anorganik', 'Residu'],
                    datasets: [{
                        data: [summaryData.organic, summaryData.inorganic, summaryData.residue],
                        backgroundColor: ['#10b981', '#f59e0b', '#f43f5e'],
                        borderWidth: 2,
                        borderColor: '#ffffff',
                        hoverOffset: 6
                    }]
                },
                options: { 
                    responsive: true, 
                    maintainAspectRatio: false, 
                    cutout: '65%', // Diubah dari 100% agar donat terlihat jelas
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: { padding: 16, usePointStyle: true }
                        }
                    }
                }
            });

           // 2. Trend Bar Chart (Grafik Batang)
            const dateMap = {};
            recordsData.forEach(r => {
                const date = r.tanggal_timbang ? r.tanggal_timbang.substring(0, 10) : 'N/A';
                if (!dateMap[date]) dateMap[date] = { organic: 0, inorganic: 0, residue: 0 };
                dateMap[date].organic += parseFloat(r.organic_kg || 0);
                dateMap[date].inorganic += parseFloat(r.inorganic_kg || 0);
                dateMap[date].residue += parseFloat(r.residue_kg || 0);
            });

            const labels = Object.keys(dateMap);
            new Chart(document.getElementById('trendChart').getContext('2d'), {
                type: 'bar', // Diganti dari 'line' menjadi 'bar'
                data: {
                    labels: labels.length ? labels : ['Belum Ada Data'],
                    datasets: [
                        { 
                            label: 'Organik (Kg)', 
                            data: labels.map(l => dateMap[l].organic), 
                            backgroundColor: '#10b981',
                            borderRadius: 6
                        },
                        { 
                            label: 'Anorganik (Kg)', 
                            data: labels.map(l => dateMap[l].inorganic), 
                            backgroundColor: '#f59e0b',
                            borderRadius: 6
                        },
                        { 
                            label: 'Residu (Kg)', 
                            data: labels.map(l => dateMap[l].residue), 
                            backgroundColor: '#f43f5e',
                            borderRadius: 6
                        }
                    ]
                },
                options: { 
                    responsive: true, 
                    maintainAspectRatio: false,
                    scales: {
                        y: { beginAtZero: true }
                    },
                    plugins: {
                        legend: {
                            position: 'top',
                            labels: { usePointStyle: true }
                        }
                    }
                }
            });
        });
    </script>
</body>
</html>
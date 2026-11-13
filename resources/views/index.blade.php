<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Data Warga & Rekap Sampah - Kader KKN</title>

    <!-- Tailwind CSS v3 via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#ecfdf5',
                            100: '#d1fae5',
                            500: '#10b981',
                            600: '#059669',
                            700: '#047857'
                        }
                    }
                }
            }
        }
    </script>

    <!-- FontAwesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        html, body {
            overflow-x: hidden !important;
            width: 100%;
            font-family: 'Plus Jakarta Sans', sans-serif;
            -webkit-tap-highlight-color: transparent;
        }
        .custom-scrollbar::-webkit-scrollbar { height: 5px; width: 5px; }
        .custom-scrollbar::-webkit-scrollbar-track { background: #f1f5f9; }
        .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 9999px; }
        
        @keyframes highlightFade {
            0% { background-color: #d1fae5; transform: scale(1.02); }
            100% { background-color: white; transform: scale(1); }
        }
        .card-highlight { 
            animation: highlightFade 1.2s cubic-bezier(0.16, 1, 0.3, 1); 
        }

        @media print {
            header, footer, #toastContainer, #createModal, #editModal, .no-print, button, input {
                display: none !important;
            }
            body { background: white !important; color: black !important; }
            main { max-width: 100% !important; padding: 0 !important; }
            .shadow-xs, .shadow-sm, .shadow-md { box-shadow: none !important; border: 1px solid #e2e8f0 !important; }
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen antialiased flex flex-col w-full overflow-x-hidden">

    <!-- Toast Notification Container (Floating) -->
    <div id="toastContainer" class="fixed top-4 right-4 z-50 flex flex-col gap-2 max-w-sm w-full pointer-events-none px-3 sm:px-0"></div>

    <!-- HEADER RESPONSIF & MOBILE-FIRST -->
    <header class="bg-white border-b border-slate-200 sticky top-0 z-30 shadow-xs w-full">
        <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 py-2.5 sm:py-3.5">
            
            <div class="flex items-center justify-between gap-2">
                <!-- Branding -->
                <div class="flex items-center gap-2.5 sm:gap-3 min-w-0">
                    <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-xl bg-emerald-600 flex items-center justify-center text-white shadow-sm shadow-emerald-200 shrink-0">
                        <i class="fa-solid fa-users text-lg"></i>
                    </div>
                    <div class="min-w-0">
                        <div class="flex items-center gap-1.5">
                            <h1 class="text-sm sm:text-lg font-bold text-slate-900 leading-tight truncate">
                                Data Warga
                            </h1>
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] sm:text-xs font-semibold bg-emerald-100 text-emerald-800 shrink-0">
                                KKN Sampah
                            </span>
                        </div>
                        <p class="text-[11px] sm:text-xs text-slate-500 font-medium truncate">
                            Pencatatan Penimbangan Sampah
                        </p>
                    </div>
                </div>

                <!-- Navigasi Cepat Mobile (Ikon Saja Agar Tidak Sesak) -->
                <div class="flex sm:hidden items-center gap-1.5 shrink-0">
                    <a href="{{ route('dashboard') }}" class="min-h-[38px] min-w-[38px] flex items-center justify-center rounded-xl text-slate-600 hover:bg-slate-100 bg-slate-50 border border-slate-200 text-sm active:scale-95 transition-all" title="Lihat Dashboard & Grafik">
                        <i class="fa-solid fa-chart-pie"></i>
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="min-h-[38px] min-w-[38px] flex items-center justify-center rounded-xl text-rose-500 hover:bg-rose-50 bg-rose-50/50 border border-rose-100 text-sm active:scale-95 transition-all" title="Keluar">
                            <i class="fa-solid fa-right-from-bracket"></i>
                        </button>
                    </form>
                </div>

                <!-- Navigasi Desktop / Tablet -->
                <div class="hidden sm:flex items-center gap-2">
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center px-3 py-2 text-xs sm:text-sm font-bold rounded-xl text-slate-600 hover:bg-slate-100 transition-colors">
                        <i class="fa-solid fa-chart-pie mr-1.5 text-slate-400"></i> Dashboard
                    </a>
                    <a href="{{ route('waste.index') }}" class="inline-flex items-center px-3 py-2 text-xs sm:text-sm font-bold rounded-xl bg-emerald-50 text-emerald-700 border border-emerald-200">
                        <i class="fa-solid fa-users mr-1.5 text-emerald-600"></i> Data Warga
                    </a>
                    <form action="{{ route('logout') }}" method="POST" class="inline ml-1">
                        @csrf
                        <button type="submit" class="px-3 py-2 text-xs sm:text-sm font-bold rounded-xl text-rose-600 hover:bg-rose-50 transition-colors" title="Logout">
                            <i class="fa-solid fa-right-from-bracket mr-1"></i> Keluar
                        </button>
                    </form>
                </div>
            </div>

            <!-- Baris Aksi Cepat (Tombol Tambah, Export, Cetak) -->
            <div class="mt-2.5 pt-2.5 border-t border-slate-100 flex items-center justify-between gap-2">
                <div class="text-[11px] sm:text-xs font-semibold text-slate-500 truncate hidden xs:block">
                    Total: <strong id="stat-grand-total-head" class="text-slate-800 font-extrabold">{{ number_format($summary['grand_total_kg'] ?? 0, 2, ',', '.') }}</strong> Kg
                </div>

                <div class="flex items-center gap-1.5 sm:gap-2 w-full xs:w-auto justify-end">
                    <a href="{{ route('waste.export') }}" class="min-h-[38px] inline-flex items-center justify-center px-2.5 sm:px-3 py-2 text-xs font-semibold rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 border border-slate-200 transition-colors active:scale-95" title="Download Excel/CSV">
                        <i class="fa-solid fa-file-excel text-emerald-600 mr-1 sm:mr-1.5"></i>
                        <span class="text-[11px] sm:text-xs">Export</span>
                    </a>
                    <button type="button" onclick="window.print()" class="min-h-[38px] inline-flex items-center justify-center px-2.5 sm:px-3 py-2 text-xs font-semibold rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 border border-slate-200 transition-colors active:scale-95" title="Cetak Laporan">
                        <i class="fa-solid fa-print text-slate-600 mr-1 sm:mr-1.5"></i>
                        <span class="text-[11px] sm:text-xs">Cetak</span>
                    </button>
                    <button type="button" onclick="openModal('createModal')" class="min-h-[38px] flex-1 xs:flex-initial inline-flex items-center justify-center px-3 sm:px-4 py-2 text-xs sm:text-sm font-bold rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white shadow-sm shadow-emerald-200 transition-all active:scale-95">
                        <i class="fa-solid fa-plus mr-1.5"></i>
                        <span>Catat Sampah</span>
                    </button>
                </div>
            </div>

        </div>
    </header>

    <!-- MAIN CONTAINER -->
    <main class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 py-3.5 sm:py-6 flex-1 w-full space-y-4 sm:space-y-5">

        <!-- ========================================== -->
        <!-- SECTION 1: RINGKASAN METRIK (DASHBOARD)    -->
        <!-- ========================================== -->
        <section aria-label="Ringkasan Statistik Sampah">
            <!-- Grid 2 Kolom di HP, 4 Kolom di Laptop -->
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-2.5 sm:gap-4">
                
                <!-- 1. Organik -->
                <div class="bg-white rounded-2xl p-3 sm:p-4 border border-slate-200/80 shadow-xs relative overflow-hidden flex flex-col justify-between">
                    <div class="flex items-center justify-between mb-1 sm:mb-2">
                        <span class="text-[10px] sm:text-xs font-bold text-slate-500 uppercase tracking-wide">Organik</span>
                        <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center text-xs sm:text-sm shrink-0">
                            <i class="fa-solid fa-apple-whole"></i>
                        </div>
                    </div>
                    <div>
                        <div class="text-lg sm:text-2xl font-extrabold text-emerald-700 tracking-tight truncate">
                            <span id="stat-organic">{{ number_format($summary['total_organic_kg'] ?? 0, 2, ',', '.') }}</span>
                            <span class="text-[10px] sm:text-xs font-semibold text-emerald-600">Kg</span>
                        </div>
                        <p class="text-[10px] sm:text-[11px] text-slate-400 mt-0.5 truncate">Sisa makanan & daun</p>
                    </div>
                    <div class="absolute bottom-0 left-0 right-0 h-1 bg-emerald-500"></div>
                </div>

                <!-- 2. Anorganik -->
                <div class="bg-white rounded-2xl p-3 sm:p-4 border border-slate-200/80 shadow-xs relative overflow-hidden flex flex-col justify-between">
                    <div class="flex items-center justify-between mb-1 sm:mb-2">
                        <span class="text-[10px] sm:text-xs font-bold text-slate-500 uppercase tracking-wide">Anorganik</span>
                        <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center text-xs sm:text-sm shrink-0">
                            <i class="fa-solid fa-bottle-water"></i>
                        </div>
                    </div>
                    <div>
                        <div class="text-lg sm:text-2xl font-extrabold text-amber-700 tracking-tight truncate">
                            <span id="stat-inorganic">{{ number_format($summary['total_inorganic_kg'] ?? 0, 2, ',', '.') }}</span>
                            <span class="text-[10px] sm:text-xs font-semibold text-amber-600">Kg</span>
                        </div>
                        <p class="text-[10px] sm:text-[11px] text-slate-400 mt-0.5 truncate">Plastik, kardus, kaleng</p>
                    </div>
                    <div class="absolute bottom-0 left-0 right-0 h-1 bg-amber-500"></div>
                </div>

                <!-- 3. Residu -->
                <div class="bg-white rounded-2xl p-3 sm:p-4 border border-slate-200/80 shadow-xs relative overflow-hidden flex flex-col justify-between">
                    <div class="flex items-center justify-between mb-1 sm:mb-2">
                        <span class="text-[10px] sm:text-xs font-bold text-slate-500 uppercase tracking-wide">Residu</span>
                        <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg bg-rose-50 text-rose-600 flex items-center justify-center text-xs sm:text-sm shrink-0">
                            <i class="fa-solid fa-trash-can"></i>
                        </div>
                    </div>
                    <div>
                        <div class="text-lg sm:text-2xl font-extrabold text-rose-700 tracking-tight truncate">
                            <span id="stat-residue">{{ number_format($summary['total_residue_kg'] ?? 0, 2, ',', '.') }}</span>
                            <span class="text-[10px] sm:text-xs font-semibold text-rose-600">Kg</span>
                        </div>
                        <p class="text-[10px] sm:text-[11px] text-slate-400 mt-0.5 truncate">Popok & residu</p>
                    </div>
                    <div class="absolute bottom-0 left-0 right-0 h-1 bg-rose-500"></div>
                </div>

                <!-- 4. Warga / KK Terdata -->
                <div class="bg-white rounded-2xl p-3 sm:p-4 border border-slate-200/80 shadow-xs relative overflow-hidden flex flex-col justify-between">
                    <div class="flex items-center justify-between mb-1 sm:mb-2">
                        <span class="text-[10px] sm:text-xs font-bold text-slate-500 uppercase tracking-wide">KK Terdata</span>
                        <div class="w-7 h-7 sm:w-8 sm:h-8 rounded-lg bg-sky-50 text-sky-600 flex items-center justify-center text-xs sm:text-sm shrink-0">
                            <i class="fa-solid fa-house-chimney-user"></i>
                        </div>
                    </div>
                    <div>
                        <div class="text-lg sm:text-2xl font-extrabold text-sky-800 tracking-tight truncate">
                            <span id="stat-residents">{{ number_format($summary['total_residents'] ?? 0, 0, ',', '.') }}</span>
                            <span class="text-[10px] sm:text-xs font-semibold text-sky-600">KK</span>
                        </div>
                        <p class="text-[10px] sm:text-[11px] text-slate-400 mt-0.5 truncate">
                            <span id="stat-records">{{ $summary['total_records'] ?? 0 }}</span> kali timbang
                        </p>
                    </div>
                    <div class="absolute bottom-0 left-0 right-0 h-1 bg-sky-500"></div>
                </div>

            </div>
        </section>

        <!-- ========================================== -->
        <!-- SECTION 2: SEARCH & FILTER TOOLBAR        -->
        <!-- ========================================== -->
        <section class="bg-white p-3 sm:p-4 rounded-2xl border border-slate-200/80 shadow-xs flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-2.5">
            <div class="min-w-0">
                <h2 class="text-xs sm:text-sm font-bold text-slate-800 flex items-center gap-1.5 truncate">
                    <i class="fa-solid fa-layer-group text-emerald-600"></i>
                    Daftar Rekapitulasi Sampah Warga
                </h2>
                <p class="text-[10px] sm:text-xs text-slate-400 truncate">
                    Pencatatan murni berbasis data teks warga dan bobot sampah
                </p>
            </div>

            <!-- Input Pencarian Real-Time -->
            <div class="relative w-full sm:w-80 shrink-0">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                <input type="text" id="searchInput" oninput="filterCards()" placeholder="Cari No KK, Nama, atau Alamat..." 
                    class="w-full pl-9 pr-3.5 py-2 text-xs sm:text-sm rounded-xl border border-slate-200 bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-colors">
            </div>
        </section>

        <!-- ============================================================== -->
        <!-- SECTION 3: GRID KARTU RESPONSIF (1 KOLOM DI HP, 2-4 DI LAPTOP) -->
        <!-- ============================================================== -->
        <section aria-label="Daftar Data Warga">
            
            <!-- Grid Responsif: 1 Kolom di HP (Sangat Nyaman), 2 Kolom di Tablet, 3-4 di Laptop -->
            <div id="wasteCardGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-3 sm:gap-4.5 w-full">
                @forelse ($records as $item)
                    @php
                        $totalKg = (float) $item->organic_kg + (float) $item->inorganic_kg + (float) $item->residue_kg;
                        $searchPayload = strtolower(($item->resident->no_kk ?? '') . ' ' . ($item->resident->kepala_keluarga ?? '') . ' ' . ($item->resident->alamat ?? ''));
                    @endphp
                    <div id="card-{{ $item->id }}" 
                         class="bg-white rounded-2xl border border-slate-200/90 shadow-xs hover:shadow-md transition-all flex flex-col justify-between overflow-hidden waste-card"
                         data-search="{{ $searchPayload }}"
                         data-id="{{ $item->id }}"
                         data-organic="{{ $item->organic_kg }}"
                         data-inorganic="{{ $item->inorganic_kg }}"
                         data-residue="{{ $item->residue_kg }}"
                         data-total="{{ $totalKg }}">
                        
                        <!-- Header Kartu: Tanggal & Aksi Cepat -->
                        <div class="px-3.5 py-2.5 bg-slate-50/80 border-b border-slate-100 flex items-center justify-between gap-2">
                            <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600">
                                <i class="fa-regular fa-calendar text-emerald-600 text-xs"></i>
                                <span class="col-date">{{ \Carbon\Carbon::parse($item->tanggal_timbang)->format('d/m/Y') }}</span>
                            </span>
                            
                            <!-- Tombol Edit & Hapus (Touch Friendly Target) -->
                            <div class="flex items-center gap-1">
                                <button type="button" 
                                    onclick="openEditModal({{ json_encode($item) }})" 
                                    class="w-7 h-7 rounded-lg text-slate-400 hover:text-emerald-700 hover:bg-emerald-50 active:bg-emerald-100 flex items-center justify-center transition-colors"
                                    title="Edit Data">
                                    <i class="fa-solid fa-pen-to-square text-xs"></i>
                                </button>
                                <button type="button" 
                                    onclick="deleteWaste({{ $item->id }}, this)" 
                                    class="w-7 h-7 rounded-lg text-slate-400 hover:text-rose-700 hover:bg-rose-50 active:bg-rose-100 flex items-center justify-center transition-colors"
                                    title="Hapus Data">
                                    <i class="fa-solid fa-trash-can text-xs"></i>
                                </button>
                            </div>
                        </div>

                        <!-- Isi Data Warga -->
                        <div class="p-3.5 space-y-2.5 flex-1 flex flex-col justify-between">
                            <div>
                                <!-- Nama Kepala Keluarga -->
                                <h3 class="font-bold text-sm sm:text-base text-slate-900 leading-snug break-words col-name">
                                    {{ $item->resident->kepala_keluarga ?? '-' }}
                                </h3>

                                <!-- No KK & Anggota Keluarga -->
                                <div class="flex items-center flex-wrap gap-1.5 mt-1 text-[11px] font-mono text-slate-500">
                                    <span class="bg-slate-100 px-2 py-0.5 rounded-md font-bold text-slate-700 border border-slate-200/60 col-kk">
                                        {{ $item->resident->no_kk ?? '-' }}
                                    </span>
                                    <span class="text-slate-400">•</span>
                                    <span class="text-slate-600 font-sans font-medium col-members">
                                        {{ $item->resident->jumlah_anggota ?? 1 }} Org
                                    </span>
                                </div>

                                <!-- Alamat -->
                                <div class="text-[11px] sm:text-xs text-slate-600 mt-2 flex items-start gap-1.5 leading-relaxed">
                                    <i class="fa-solid fa-location-dot text-rose-500 mt-0.5 text-[11px] shrink-0"></i>
                                    <span class="break-words col-address">{{ $item->resident->alamat ?? '-' }}</span>
                                </div>
                            </div>

                            <!-- Bobot 3 Kategori Sampah (Organik, Anorganik, Residu) -->
                            <div class="grid grid-cols-3 gap-1.5 pt-2.5 border-t border-slate-100 text-center">
                                <div class="bg-emerald-50/70 border border-emerald-100/60 rounded-xl p-1.5">
                                    <span class="block text-[9px] font-bold text-emerald-800 uppercase">Organik</span>
                                    <span class="text-xs sm:text-sm font-extrabold text-emerald-700 col-organic">
                                        {{ number_format($item->organic_kg, 2, ',', '.') }}
                                    </span>
                                </div>
                                <div class="bg-amber-50/70 border border-amber-100/60 rounded-xl p-1.5">
                                    <span class="block text-[9px] font-bold text-amber-800 uppercase">Anorganik</span>
                                    <span class="text-xs sm:text-sm font-extrabold text-amber-700 col-inorganic">
                                        {{ number_format($item->inorganic_kg, 2, ',', '.') }}
                                    </span>
                                </div>
                                <div class="bg-rose-50/70 border border-rose-100/60 rounded-xl p-1.5">
                                    <span class="block text-[9px] font-bold text-rose-800 uppercase">Residu</span>
                                    <span class="text-xs sm:text-sm font-extrabold text-rose-700 col-residue">
                                        {{ number_format($item->residue_kg, 2, ',', '.') }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Footer Total Bobot Sampah -->
                        <div class="px-3.5 py-2 bg-slate-900 text-white flex items-center justify-between text-xs mt-auto">
                            <span class="text-slate-300 font-medium text-[11px]">Total Timbangan:</span>
                            <span class="font-extrabold text-emerald-400 text-sm col-total">
                                {{ number_format($totalKg, 2, ',', '.') }} Kg
                            </span>
                        </div>

                    </div>
                @empty
                    <!-- Placeholder Jika Data Kosong -->
                    <div id="emptyState" class="col-span-full py-12 text-center text-slate-400 bg-white rounded-2xl border border-slate-200">
                        <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-2 text-xl">
                            <i class="fa-solid fa-box-open"></i>
                        </div>
                        <p class="font-bold text-sm text-slate-700">Belum ada data penimbangan sampah</p>
                        <p class="text-xs text-slate-400 mt-1">Gunakan tombol "Catat Sampah" di atas untuk menambahkan data baru.</p>
                    </div>
                @endforelse
            </div>

            <!-- Pesan jika hasil pencarian tidak ditemukan -->
            <div id="noSearchResult" class="hidden py-10 text-center text-slate-400 bg-white rounded-2xl border border-slate-200 mt-2">
                <i class="fa-solid fa-magnifying-glass text-2xl text-slate-300 mb-2"></i>
                <p class="font-semibold text-slate-600 text-sm">Data tidak ditemukan</p>
                <p class="text-xs text-slate-400 mt-0.5">Coba gunakan kata kunci nomor KK, nama, atau alamat lain.</p>
            </div>

        </section>

    </main>

    <!-- FOOTER -->
    <footer class="bg-white border-t border-slate-200 mt-auto py-3.5 text-center text-xs text-slate-400">
        <div class="max-w-7xl mx-auto px-4">
            Aplikasi KKN Sampah Tuntas &copy; {{ date('Y') }} • Sistem Rekapitulasi Sampah Mandiri Desa
        </div>
    </footer>

    <!-- ============================================================== -->
    <!-- MODAL 1: TAMBAH DATA PENIMBANGAN (MURNI TEKS, TANPA FOTO)      -->
    <!-- ============================================================== -->
    <div id="createModal" class="fixed inset-0 z-50 hidden bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-3 sm:p-4 overflow-y-auto">
        <div class="bg-white rounded-2xl max-w-lg w-full shadow-2xl border border-slate-200 overflow-hidden my-auto animate-in fade-in zoom-in duration-150">
            
            <div class="px-5 py-3.5 bg-emerald-600 text-white flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-plus-circle text-base"></i>
                    <h3 class="font-bold text-sm sm:text-base">Catat Penimbangan Sampah</h3>
                </div>
                <button type="button" onclick="closeModal('createModal')" class="text-white/80 hover:text-white p-1">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <form id="createForm" class="p-4 sm:p-5 space-y-3.5">
                @csrf

                <!-- Section: Identitas Warga -->
                <div class="space-y-2.5">
                    <h4 class="text-[11px] font-bold text-slate-500 uppercase tracking-wider flex items-center gap-1.5">
                        <i class="fa-solid fa-id-card text-emerald-600"></i> Data Identitas Warga
                    </h4>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Nomor Kartu Keluarga (KK) <span class="text-rose-500">*</span></label>
                            <input type="text" name="no_kk" inputmode="numeric" required maxlength="20" placeholder="16 digit No KK"
                                class="w-full px-3 py-2 text-xs sm:text-sm rounded-xl border border-slate-300 bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Nama Kepala Keluarga <span class="text-rose-500">*</span></label>
                            <input type="text" name="kepala_keluarga" required placeholder="Contoh: Bpk. Budi Santoso"
                                class="w-full px-3 py-2 text-xs sm:text-sm rounded-xl border border-slate-300 bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Alamat (RT / RW / Dusun)</label>
                            <input type="text" name="alamat" placeholder="Contoh: RT 02 RW 01"
                                class="w-full px-3 py-2 text-xs sm:text-sm rounded-xl border border-slate-300 bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Jumlah Anggota Keluarga</label>
                            <input type="number" name="jumlah_anggota" min="1" value="4"
                                class="w-full px-3 py-2 text-xs sm:text-sm rounded-xl border border-slate-300 bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500">
                        </div>
                    </div>
                </div>

                <hr class="border-slate-100">

                <!-- Section: Hasil Penimbangan -->
                <div class="space-y-2.5">
                    <h4 class="text-[11px] font-bold text-slate-500 uppercase tracking-wider flex items-center gap-1.5">
                        <i class="fa-solid fa-weight-scale text-emerald-600"></i> Hasil Timbangan Sampah (Kg)
                    </h4>

                    <div class="grid grid-cols-3 gap-2">
                        <div>
                            <label class="block text-[10px] sm:text-xs font-bold text-emerald-800 mb-1">Organik (Kg) *</label>
                            <input type="number" step="0.01" min="0" name="organic_kg" value="0.00" required
                                class="w-full px-2.5 py-2 text-xs sm:text-sm rounded-xl border border-emerald-300 bg-emerald-50/30 text-right font-bold text-emerald-900 focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500">
                        </div>
                        <div>
                            <label class="block text-[10px] sm:text-xs font-bold text-amber-800 mb-1">Anorganik (Kg) *</label>
                            <input type="number" step="0.01" min="0" name="inorganic_kg" value="0.00" required
                                class="w-full px-2.5 py-2 text-xs sm:text-sm rounded-xl border border-amber-300 bg-amber-50/30 text-right font-bold text-amber-900 focus:outline-none focus:ring-2 focus:ring-amber-500/20 focus:border-amber-500">
                        </div>
                        <div>
                            <label class="block text-[10px] sm:text-xs font-bold text-rose-800 mb-1">Residu (Kg) *</label>
                            <input type="number" step="0.01" min="0" name="residue_kg" value="0.00" required
                                class="w-full px-2.5 py-2 text-xs sm:text-sm rounded-xl border border-rose-300 bg-rose-50/30 text-right font-bold text-rose-900 focus:outline-none focus:ring-2 focus:ring-rose-500/20 focus:border-rose-500">
                        </div>
                    </div>
                </div>

                <!-- Section: Tanggal Timbang -->
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Timbang</label>
                    <input type="date" name="tanggal_timbang" value="{{ date('Y-m-d') }}" required
                        class="w-full px-3 py-2 text-xs sm:text-sm rounded-xl border border-slate-300 bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500">
                </div>

                <!-- Action Buttons -->
                <div class="pt-3 border-t border-slate-200 flex items-center justify-end gap-2">
                    <button type="button" onclick="closeModal('createModal')" 
                        class="min-h-[40px] px-4 py-2 text-xs sm:text-sm font-semibold rounded-xl text-slate-600 bg-slate-100 hover:bg-slate-200 active:bg-slate-300 transition-colors">
                        Batal
                    </button>
                    <button type="submit" id="btnSubmitCreate"
                        class="min-h-[40px] px-5 py-2 text-xs sm:text-sm font-bold rounded-xl text-white bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800 shadow-sm shadow-emerald-200 transition-all flex items-center gap-1.5">
                        <span id="btnSubmitText">Simpan Data</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ============================================================== -->
    <!-- MODAL 2: EDIT DATA PENIMBANGAN (MURNI TEKS)                    -->
    <!-- ============================================================== -->
    <div id="editModal" class="fixed inset-0 z-50 hidden bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-3 sm:p-4 overflow-y-auto">
        <div class="bg-white rounded-2xl max-w-lg w-full shadow-2xl border border-slate-200 overflow-hidden my-auto animate-in fade-in zoom-in duration-150">
            
            <div class="px-5 py-3.5 bg-slate-800 text-white flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <i class="fa-solid fa-pen-to-square text-emerald-400"></i>
                    <h3 class="font-bold text-sm sm:text-base">Edit Data Penimbangan</h3>
                </div>
                <button type="button" onclick="closeModal('editModal')" class="text-white/80 hover:text-white p-1">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>

            <form id="editForm" class="p-4 sm:p-5 space-y-3.5">
                @csrf
                <input type="hidden" id="edit_record_id" name="id">

                <!-- Identitas Warga -->
                <div class="space-y-2.5">
                    <h4 class="text-[11px] font-bold text-slate-500 uppercase tracking-wider flex items-center gap-1.5">
                        <i class="fa-solid fa-id-card text-emerald-600"></i> Data Identitas Warga
                    </h4>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Nomor KK</label>
                            <input type="text" id="edit_no_kk" name="no_kk" required
                                class="w-full px-3 py-2 text-xs sm:text-sm rounded-xl border border-slate-300 bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Nama Kepala Keluarga</label>
                            <input type="text" id="edit_kepala_keluarga" name="kepala_keluarga" required
                                class="w-full px-3 py-2 text-xs sm:text-sm rounded-xl border border-slate-300 bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Alamat</label>
                            <input type="text" id="edit_alamat" name="alamat"
                                class="w-full px-3 py-2 text-xs sm:text-sm rounded-xl border border-slate-300 bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Jumlah Anggota</label>
                            <input type="number" id="edit_jumlah_anggota" name="jumlah_anggota" min="1"
                                class="w-full px-3 py-2 text-xs sm:text-sm rounded-xl border border-slate-300 bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500">
                        </div>
                    </div>
                </div>

                <hr class="border-slate-100">

                <!-- Timbangan -->
                <div class="space-y-2.5">
                    <h4 class="text-[11px] font-bold text-slate-500 uppercase tracking-wider flex items-center gap-1.5">
                        <i class="fa-solid fa-weight-scale text-emerald-600"></i> Bobot Sampah (Kg)
                    </h4>

                    <div class="grid grid-cols-3 gap-2">
                        <div>
                            <label class="block text-[10px] sm:text-xs font-bold text-emerald-800 mb-1">Organik (Kg)</label>
                            <input type="number" step="0.01" min="0" id="edit_organic_kg" name="organic_kg" required
                                class="w-full px-2.5 py-2 text-xs sm:text-sm rounded-xl border border-emerald-300 bg-emerald-50/30 text-right font-bold text-emerald-900 focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                        </div>
                        <div>
                            <label class="block text-[10px] sm:text-xs font-bold text-amber-800 mb-1">Anorganik (Kg)</label>
                            <input type="number" step="0.01" min="0" id="edit_inorganic_kg" name="inorganic_kg" required
                                class="w-full px-2.5 py-2 text-xs sm:text-sm rounded-xl border border-amber-300 bg-amber-50/30 text-right font-bold text-amber-900 focus:outline-none focus:ring-2 focus:ring-amber-500/20">
                        </div>
                        <div>
                            <label class="block text-[10px] sm:text-xs font-bold text-rose-800 mb-1">Residu (Kg)</label>
                            <input type="number" step="0.01" min="0" id="edit_residue_kg" name="residue_kg" required
                                class="w-full px-2.5 py-2 text-xs sm:text-sm rounded-xl border border-rose-300 bg-rose-50/30 text-right font-bold text-rose-900 focus:outline-none focus:ring-2 focus:ring-rose-500/20">
                        </div>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Timbang</label>
                    <input type="date" id="edit_tanggal_timbang" name="tanggal_timbang" required
                        class="w-full px-3 py-2 text-xs sm:text-sm rounded-xl border border-slate-300 bg-slate-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/20">
                </div>

                <div class="pt-3 border-t border-slate-200 flex items-center justify-end gap-2">
                    <button type="button" onclick="closeModal('editModal')" 
                        class="min-h-[40px] px-4 py-2 text-xs sm:text-sm font-semibold rounded-xl text-slate-600 bg-slate-100 hover:bg-slate-200 transition-colors">
                        Batal
                    </button>
                    <button type="submit" id="btnSubmitEdit"
                        class="min-h-[40px] px-5 py-2 text-xs sm:text-sm font-bold rounded-xl text-white bg-emerald-600 hover:bg-emerald-700 active:bg-emerald-800 shadow-sm transition-all flex items-center gap-1.5">
                        <span id="btnEditSubmitText">Perbarui Data</span>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- ============================================================== -->
    <!-- JAVASCRIPT: INSTANT REAL-TIME ACTIONS (ZERO LAG & DEPENDENCY)   -->
    <!-- ============================================================== -->
    <script>
        // State Ringkasan Sinkron dengan Controller
        let summaryState = {
            totalOrganic: {{ (float) ($summary['total_organic_kg'] ?? 0) }},
            totalInorganic: {{ (float) ($summary['total_inorganic_kg'] ?? 0) }},
            totalResidue: {{ (float) ($summary['total_residue_kg'] ?? 0) }},
            grandTotal: {{ (float) ($summary['grand_total_kg'] ?? 0) }},
            totalResidents: {{ (int) ($summary['total_residents'] ?? 0) }},
            totalRecords: {{ (int) ($summary['total_records'] ?? 0) }}
        };

        // Cache Data Penimbangan di Memori Client
        const initialRecords = {!! json_encode($records) !!};
        let recordsState = Array.isArray(initialRecords) ? initialRecords : Object.values(initialRecords);

        // 1. UPDATE ANGKA DASHBOARD SECARA REAL-TIME TANPA JEDA
        function updateDashboardUI() {
            const formatKg = num => (Math.max(0, num)).toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            const formatInt = num => (Math.max(0, num)).toLocaleString('id-ID');

            document.getElementById('stat-organic').innerText = formatKg(summaryState.totalOrganic);
            document.getElementById('stat-inorganic').innerText = formatKg(summaryState.totalInorganic);
            document.getElementById('stat-residue').innerText = formatKg(summaryState.totalResidue);
            
            const grandTotalStr = formatKg(summaryState.grandTotal);
            const grandTotalEl = document.getElementById('stat-grand-total-head');
            if (grandTotalEl) grandTotalEl.innerText = grandTotalStr;

            document.getElementById('stat-residents').innerText = formatInt(summaryState.totalResidents);
            document.getElementById('stat-records').innerText = formatInt(summaryState.totalRecords);
        }

        // 2. FILTER PENCARIAN REAL-TIME
        function filterCards() {
            const keyword = document.getElementById('searchInput').value.toLowerCase().trim();
            const cards = document.querySelectorAll('.waste-card');
            let visibleCount = 0;

            cards.forEach(card => {
                const searchPayload = card.getAttribute('data-search') || '';
                if (searchPayload.includes(keyword)) {
                    card.style.display = "";
                    visibleCount++;
                } else {
                    card.style.display = "none";
                }
            });

            const noResultEl = document.getElementById('noSearchResult');
            if (noResultEl) {
                noResultEl.classList.toggle('hidden', visibleCount > 0 || cards.length === 0);
            }
        }

        // 3. TAMBAH DATA (AJAX POST TANPA RELOAD)
        document.getElementById('createForm').addEventListener('submit', async function(e) {
            e.preventDefault();

            const btn = document.getElementById('btnSubmitCreate');
            const btnText = document.getElementById('btnSubmitText');
            const originalText = btnText.innerHTML;

            btn.disabled = true;
            btnText.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i> Menyimpan...';

            try {
                const formData = new FormData(this);
                const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

                const response = await fetch("{{ route('waste.store') }}", {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: formData
                });

                const result = await response.json();

                if (!response.ok || !result.success) {
                    throw new Error(result.message || 'Gagal menyimpan data penimbangan.');
                }

                const newItem = result.data;
                recordsState.unshift(newItem);

                // Perbarui Ringkasan Metrik
                const org = parseFloat(newItem.organic_kg || 0);
                const inorg = parseFloat(newItem.inorganic_kg || 0);
                const res = parseFloat(newItem.residue_kg || 0);

                summaryState.totalOrganic += org;
                summaryState.totalInorganic += inorg;
                summaryState.totalResidue += res;
                summaryState.grandTotal = summaryState.totalOrganic + summaryState.totalInorganic + summaryState.totalResidue;
                summaryState.totalRecords += 1;

                // Hitung apakah warga ini baru pertama kali menimbang
                const existsBefore = recordsState.slice(1).some(r => r.resident && r.resident.no_kk === newItem.resident?.no_kk);
                if (!existsBefore) {
                    summaryState.totalResidents += 1;
                }

                updateDashboardUI();

                // Masukkan Kartu Baru ke Grid HTML
                insertCardToGrid(newItem);

                this.reset();
                closeModal('createModal');
                showToast('Data penimbangan sampah berhasil disimpan!', 'success');
            } catch (err) {
                console.error(err);
                showToast(err.message, 'error');
            } finally {
                btn.disabled = false;
                btnText.innerHTML = originalText;
            }
        });

        // Helper: Format tanggal d/m/Y
        function formatDateID(dateStr) {
            if (!dateStr) return '-';
            const d = new Date(dateStr);
            if (isNaN(d)) return dateStr;
            const pad = n => n < 10 ? '0' + n : n;
            return `${pad(d.getDate())}/${pad(d.getMonth() + 1)}/${d.getFullYear()}`;
        }

        // Helper: Sisipkan Kartu Baru ke DOM
        function insertCardToGrid(item) {
            const grid = document.getElementById('wasteCardGrid');
            const emptyState = document.getElementById('emptyState');
            if (emptyState) emptyState.remove();

            const totalKg = (parseFloat(item.organic_kg || 0) + parseFloat(item.inorganic_kg || 0) + parseFloat(item.residue_kg || 0)).toFixed(2);
            const searchPayload = `${item.resident?.no_kk || ''} ${item.resident?.kepala_keluarga || ''} ${item.resident?.alamat || ''}`.toLowerCase();
            const formattedDate = formatDateID(item.tanggal_timbang);
            const itemJsonStr = JSON.stringify(item).replace(/"/g, '&quot;');

            const card = document.createElement('div');
            card.id = `card-${item.id}`;
            card.className = "bg-white rounded-2xl border border-slate-200/90 shadow-xs hover:shadow-md transition-all flex flex-col justify-between overflow-hidden waste-card card-highlight";
            card.setAttribute('data-search', searchPayload);
            card.setAttribute('data-id', item.id);
            card.setAttribute('data-organic', item.organic_kg);
            card.setAttribute('data-inorganic', item.inorganic_kg);
            card.setAttribute('data-residue', item.residue_kg);
            card.setAttribute('data-total', totalKg);

            card.innerHTML = `
                <div class="px-3.5 py-2.5 bg-slate-50/80 border-b border-slate-100 flex items-center justify-between gap-2">
                    <span class="inline-flex items-center gap-1.5 text-xs font-semibold text-slate-600">
                        <i class="fa-regular fa-calendar text-emerald-600 text-xs"></i>
                        <span class="col-date">${formattedDate}</span>
                    </span>
                    <div class="flex items-center gap-1">
                        <button type="button" onclick="openEditModal(${itemJsonStr})" class="w-7 h-7 rounded-lg text-slate-400 hover:text-emerald-700 hover:bg-emerald-50 active:bg-emerald-100 flex items-center justify-center transition-colors" title="Edit Data">
                            <i class="fa-solid fa-pen-to-square text-xs"></i>
                        </button>
                        <button type="button" onclick="deleteWaste(${item.id}, this)" class="w-7 h-7 rounded-lg text-slate-400 hover:text-rose-700 hover:bg-rose-50 active:bg-rose-100 flex items-center justify-center transition-colors" title="Hapus Data">
                            <i class="fa-solid fa-trash-can text-xs"></i>
                        </button>
                    </div>
                </div>

                <div class="p-3.5 space-y-2.5 flex-1 flex flex-col justify-between">
                    <div>
                        <h3 class="font-bold text-sm sm:text-base text-slate-900 leading-snug break-words col-name">
                            ${item.resident?.kepala_keluarga || '-'}
                        </h3>
                        <div class="flex items-center flex-wrap gap-1.5 mt-1 text-[11px] font-mono text-slate-500">
                            <span class="bg-slate-100 px-2 py-0.5 rounded-md font-bold text-slate-700 border border-slate-200/60 col-kk">
                                ${item.resident?.no_kk || '-'}
                            </span>
                            <span class="text-slate-400">•</span>
                            <span class="text-slate-600 font-sans font-medium col-members">
                                ${item.resident?.jumlah_anggota || 1} Org
                            </span>
                        </div>
                        <div class="text-[11px] sm:text-xs text-slate-600 mt-2 flex items-start gap-1.5 leading-relaxed">
                            <i class="fa-solid fa-location-dot text-rose-500 mt-0.5 text-[11px] shrink-0"></i>
                            <span class="break-words col-address">${item.resident?.alamat || '-'}</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-3 gap-1.5 pt-2.5 border-t border-slate-100 text-center">
                        <div class="bg-emerald-50/70 border border-emerald-100/60 rounded-xl p-1.5">
                            <span class="block text-[9px] font-bold text-emerald-800 uppercase">Organik</span>
                            <span class="text-xs sm:text-sm font-extrabold text-emerald-700 col-organic">
                                ${parseFloat(item.organic_kg).toLocaleString('id-ID', { minimumFractionDigits: 2 })}
                            </span>
                        </div>
                        <div class="bg-amber-50/70 border border-amber-100/60 rounded-xl p-1.5">
                            <span class="block text-[9px] font-bold text-amber-800 uppercase">Anorganik</span>
                            <span class="text-xs sm:text-sm font-extrabold text-amber-700 col-inorganic">
                                ${parseFloat(item.inorganic_kg).toLocaleString('id-ID', { minimumFractionDigits: 2 })}
                            </span>
                        </div>
                        <div class="bg-rose-50/70 border border-rose-100/60 rounded-xl p-1.5">
                            <span class="block text-[9px] font-bold text-rose-800 uppercase">Residu</span>
                            <span class="text-xs sm:text-sm font-extrabold text-rose-700 col-residue">
                                ${parseFloat(item.residue_kg).toLocaleString('id-ID', { minimumFractionDigits: 2 })}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="px-3.5 py-2 bg-slate-900 text-white flex items-center justify-between text-xs mt-auto">
                    <span class="text-slate-300 font-medium text-[11px]">Total Timbangan:</span>
                    <span class="font-extrabold text-emerald-400 text-sm col-total">
                        ${parseFloat(totalKg).toLocaleString('id-ID', { minimumFractionDigits: 2 })} Kg
                    </span>
                </div>
            `;

            grid.insertBefore(card, grid.firstChild);
        }

        // 4. BUKA MODAL EDIT DAN PREFILL DATA
        function openEditModal(item) {
            document.getElementById('edit_record_id').value = item.id;
            document.getElementById('edit_no_kk').value = item.resident ? item.resident.no_kk : '';
            document.getElementById('edit_kepala_keluarga').value = item.resident ? item.resident.kepala_keluarga : '';
            document.getElementById('edit_alamat').value = item.resident ? (item.resident.alamat || '') : '';
            document.getElementById('edit_jumlah_anggota').value = item.resident ? (item.resident.jumlah_anggota || 1) : 1;
            
            document.getElementById('edit_organic_kg').value = parseFloat(item.organic_kg || 0).toFixed(2);
            document.getElementById('edit_inorganic_kg').value = parseFloat(item.inorganic_kg || 0).toFixed(2);
            document.getElementById('edit_residue_kg').value = parseFloat(item.residue_kg || 0).toFixed(2);

            const dateStr = item.tanggal_timbang ? item.tanggal_timbang.substring(0, 10) : '';
            document.getElementById('edit_tanggal_timbang').value = dateStr;

            openModal('editModal');
        }

        // 5. UPDATE DATA (AJAX PUT TANPA RELOAD)
        document.getElementById('editForm').addEventListener('submit', async function(e) {
            e.preventDefault();

            const recordId = document.getElementById('edit_record_id').value;
            const btn = document.getElementById('btnSubmitEdit');
            const btnText = document.getElementById('btnEditSubmitText');
            const originalText = btnText.innerHTML;

            btn.disabled = true;
            btnText.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin"></i> Memperbarui...';

            try {
                const formData = new FormData(this);
                formData.append('_method', 'PUT');

                const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                const response = await fetch(`{{ url('/waste') }}/${recordId}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: formData
                });

                const result = await response.json();

                if (!response.ok || !result.success) {
                    throw new Error(result.message || 'Gagal memperbarui data.');
                }

                const updated = result.data;

                // Perbarui State dan Dashboard
                const idx = recordsState.findIndex(r => r.id === parseInt(recordId));
                if (idx !== -1) {
                    const old = recordsState[idx];
                    summaryState.totalOrganic += (parseFloat(updated.organic_kg) - parseFloat(old.organic_kg));
                    summaryState.totalInorganic += (parseFloat(updated.inorganic_kg) - parseFloat(old.inorganic_kg));
                    summaryState.totalResidue += (parseFloat(updated.residue_kg) - parseFloat(old.residue_kg));
                    summaryState.grandTotal = summaryState.totalOrganic + summaryState.totalInorganic + summaryState.totalResidue;

                    recordsState[idx] = updated;
                    updateDashboardUI();
                }

                // Perbarui Tampilan Kartu di DOM
                const card = document.getElementById(`card-${recordId}`);
                if (card) {
                    card.querySelector('.col-name').innerText = updated.resident?.kepala_keluarga || '-';
                    card.querySelector('.col-kk').innerText = updated.resident?.no_kk || '-';
                    card.querySelector('.col-members').innerText = `${updated.resident?.jumlah_anggota || 1} Org`;
                    card.querySelector('.col-address').innerText = updated.resident?.alamat || '-';
                    card.querySelector('.col-date').innerText = formatDateID(updated.tanggal_timbang);

                    const orgVal = parseFloat(updated.organic_kg);
                    const inorgVal = parseFloat(updated.inorganic_kg);
                    const resVal = parseFloat(updated.residue_kg);
                    const totVal = orgVal + inorgVal + resVal;

                    card.querySelector('.col-organic').innerText = orgVal.toLocaleString('id-ID', { minimumFractionDigits: 2 });
                    card.querySelector('.col-inorganic').innerText = inorgVal.toLocaleString('id-ID', { minimumFractionDigits: 2 });
                    card.querySelector('.col-residue').innerText = resVal.toLocaleString('id-ID', { minimumFractionDigits: 2 });
                    card.querySelector('.col-total').innerText = `${totVal.toLocaleString('id-ID', { minimumFractionDigits: 2 })} Kg`;

                    const newPayload = `${updated.resident?.no_kk || ''} ${updated.resident?.kepala_keluarga || ''} ${updated.resident?.alamat || ''}`.toLowerCase();
                    card.setAttribute('data-search', newPayload);

                    card.classList.add('card-highlight');
                }

                closeModal('editModal');
                showToast('Data penimbangan sampah berhasil diperbarui!', 'success');
            } catch (err) {
                console.error(err);
                showToast(err.message, 'error');
            } finally {
                btn.disabled = false;
                btnText.innerHTML = originalText;
            }
        });

        // 6. HAPUS DATA (AJAX DELETE TANPA RELOAD)
        async function deleteWaste(id, buttonEl) {
            if (!confirm('Apakah Anda yakin ingin menghapus data penimbangan ini?')) {
                return;
            }

            const originalIcon = buttonEl.innerHTML;
            buttonEl.disabled = true;
            buttonEl.innerHTML = '<i class="fa-solid fa-circle-notch fa-spin text-xs"></i>';

            try {
                const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
                const response = await fetch(`{{ url('/waste') }}/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    }
                });

                const result = await response.json();

                if (!response.ok || !result.success) {
                    throw new Error(result.message || 'Gagal menghapus data.');
                }

                // Kurangi dari State Ringkasan
                const itemIdx = recordsState.findIndex(r => r.id === id);
                if (itemIdx !== -1) {
                    const deleted = recordsState[itemIdx];
                    summaryState.totalOrganic = Math.max(0, summaryState.totalOrganic - parseFloat(deleted.organic_kg || 0));
                    summaryState.totalInorganic = Math.max(0, summaryState.totalInorganic - parseFloat(deleted.inorganic_kg || 0));
                    summaryState.totalResidue = Math.max(0, summaryState.totalResidue - parseFloat(deleted.residue_kg || 0));
                    summaryState.grandTotal = Math.max(0, summaryState.totalOrganic + summaryState.totalInorganic + summaryState.totalResidue);
                    summaryState.totalRecords = Math.max(0, summaryState.totalRecords - 1);

                    recordsState.splice(itemIdx, 1);

                    // Cek apakah KK masih punya catatan lain
                    const hasOtherRecords = recordsState.some(r => r.resident && r.resident.no_kk === deleted.resident?.no_kk);
                    if (!hasOtherRecords && summaryState.totalResidents > 0) {
                        summaryState.totalResidents -= 1;
                    }

                    updateDashboardUI();
                }

                // Animasi Hapus dari DOM
                const card = document.getElementById(`card-${id}`);
                if (card) {
                    card.style.transition = "all 0.3s cubic-bezier(0.16, 1, 0.3, 1)";
                    card.style.opacity = "0";
                    card.style.transform = "scale(0.95)";
                    setTimeout(() => {
                        card.remove();
                        if (recordsState.length === 0) {
                            const grid = document.getElementById('wasteCardGrid');
                            grid.innerHTML = `
                                <div id="emptyState" class="col-span-full py-12 text-center text-slate-400 bg-white rounded-2xl border border-slate-200">
                                    <div class="w-12 h-12 rounded-full bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-2 text-xl">
                                        <i class="fa-solid fa-box-open"></i>
                                    </div>
                                    <p class="font-bold text-sm text-slate-700">Belum ada data penimbangan sampah</p>
                                    <p class="text-xs text-slate-400 mt-1">Gunakan tombol "Catat Sampah" di atas untuk menambahkan data baru.</p>
                                </div>
                            `;
                        }
                    }, 300);
                }

                showToast('Data penimbangan sampah berhasil dihapus.', 'success');
            } catch (err) {
                console.error(err);
                showToast(err.message, 'error');
                buttonEl.disabled = false;
                buttonEl.innerHTML = originalIcon;
            }
        }

        // 7. TOAST NOTIFIKASI RINGAN & RESPONSIF
        function showToast(message, type = 'success') {
            const container = document.getElementById('toastContainer');
            const toast = document.createElement('div');
            
            const isSuccess = type === 'success';
            const bgColor = isSuccess ? 'bg-emerald-600' : 'bg-rose-600';
            const icon = isSuccess ? 'fa-circle-check' : 'fa-circle-exclamation';

            toast.className = `${bgColor} text-white px-4 py-3 rounded-xl shadow-lg pointer-events-auto flex items-center gap-2.5 text-xs sm:text-sm font-semibold transition-all transform duration-200 translate-y-2 opacity-0`;
            toast.innerHTML = `
                <i class="fa-solid ${icon} text-base shrink-0"></i>
                <span class="flex-1">${message}</span>
                <button type="button" onclick="this.parentElement.remove()" class="text-white/70 hover:text-white ml-2">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            `;

            container.appendChild(toast);

            requestAnimationFrame(() => {
                toast.classList.remove('translate-y-2', 'opacity-0');
            });

            setTimeout(() => {
                toast.classList.add('opacity-0', 'translate-y-2');
                setTimeout(() => toast.remove(), 250);
            }, 3200);
        }

        // Helper: Buka & Tutup Modal
        function openModal(id) {
            const modal = document.getElementById(id);
            if (modal) {
                modal.classList.remove('hidden');
                document.body.classList.add('overflow-hidden');
            }
        }

        function closeModal(id) {
            const modal = document.getElementById(id);
            if (modal) {
                modal.classList.add('hidden');
                document.body.classList.remove('overflow-hidden');
            }
        }

        // Shortcut ESC untuk menutup modal
        document.addEventListener('keydown', e => {
            if (e.key === 'Escape') {
                closeModal('createModal');
                closeModal('editModal');
            }
        });
    </script>
</body>
</html>

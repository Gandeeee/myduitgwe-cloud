@extends('layouts.app')

@section('title', 'My Duit Gwe')

@section('content')
<div id="scroll-progress"></div>

<nav data-navbar class="fixed top-4 left-4 right-4 z-50 max-w-6xl mx-auto bg-white/85 backdrop-blur-xl border border-stone-200/80 rounded-2xl shadow-sm navbar-scroll">
    <div class="px-4 sm:px-5">
        <div class="flex items-center justify-between h-14">
            <div class="flex items-center gap-2.5">
                <img src="{{ asset('img/logo_app.png') }}" alt="My Duit Gwe" class="w-8 h-8 rounded-xl">
                <span class="text-lg font-heading font-bold text-stone-800 tracking-tight">My Duit Gwe</span>
            </div>
            <a href="{{ route('dashboard') }}"
               class="inline-flex items-center gap-1.5 bg-primary-600 text-white px-4 py-2 rounded-xl font-medium text-sm hover:bg-primary-700 transition-all duration-200 btn-press cursor-pointer">
                Mulai Catat
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>
    </div>
</nav>

<main>
    <section class="min-h-[90vh] flex items-center px-4 relative overflow-hidden bg-gradient-to-b from-emerald-50/80 via-white to-stone-50 gradient-mesh">
        <div class="absolute inset-0 pointer-events-none">
            <div id="particles-container" class="absolute inset-0 overflow-hidden"></div>
            <div class="blob w-96 h-96 bg-emerald-200/20 absolute -top-20 -left-20"></div>
            <div class="blob w-80 h-80 bg-amber-200/15 absolute top-1/3 -right-20" style="animation-delay: -3s;"></div>
            <div class="blob w-64 h-64 bg-emerald-300/10 absolute bottom-10 left-1/3" style="animation-delay: -5s;"></div>
            <div class="dot-grid absolute inset-0 opacity-[0.03]"></div>
            <svg class="absolute bottom-0 left-0 w-full h-24 text-stone-50" viewBox="0 0 1440 100" preserveAspectRatio="none" fill="currentColor">
                <path d="M0,50 C360,100 720,0 1440,50 L1440,100 L0,100 Z"/>
            </svg>
        </div>

        <div class="max-w-6xl mx-auto w-full relative z-10 pt-16">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
                <div>
                    <div class="inline-flex items-center gap-2 text-sm font-medium text-amber-700 bg-amber-50 px-4 py-1.5 rounded-full border border-amber-200/80 mb-6 reveal">
                        <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Pencatat Keuangan Mahasiswa
                    </div>
                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-heading font-extrabold leading-[1.1] tracking-tight">
                        <span class="text-stone-900">Catat Pengeluaran</span>
                        <br>
                        <span class="gradient-text"><span id="typewriter-text">Kendali Uang Jajanmu</span><span id="typewriter-cursor"></span></span>
                    </h1>
                    <p class="mt-5 text-lg text-stone-500 leading-relaxed max-w-md reveal reveal-delay-1">
                        Pantau setiap rupiah yang kamu keluarkan. Dari makanan, transportasi, sampai tugas kuliah — semua tercatat rapi.
                    </p>
                    <div class="mt-8 flex items-center gap-3 reveal reveal-delay-2">
                        <a href="{{ route('dashboard') }}"
                           class="ripple-btn inline-flex items-center gap-2 bg-gradient-to-r from-amber-400 to-amber-500 text-white px-6 py-3 rounded-xl font-heading font-semibold text-base hover:from-amber-500 hover:to-amber-600 transition-all duration-200 btn-press cta-glow cursor-pointer shadow-lg shadow-amber-400/20">
                            Mulai Sekarang
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                            </svg>
                        </a>
                        <a href="#features"
                           class="inline-flex items-center gap-2 text-stone-500 px-5 py-3 rounded-xl font-medium hover:text-stone-800 transition-colors duration-200 cursor-pointer">
                            Pelajari Dulu
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 14l-7 7m0 0l-7-7m7 7V3"/>
                            </svg>
                        </a>
                    </div>
                </div>
                <div class="hidden lg:block reveal-right">
                    <div data-tilt class="shimmer-border-wrap card-hover bg-white/80 backdrop-blur-sm border border-stone-200/80 rounded-2xl p-6 relative">
                        <div class="absolute -top-3 -right-3 w-12 h-12 bg-amber-400 rounded-full flex items-center justify-center shadow-lg shadow-amber-400/30">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div class="flex items-center justify-between mb-5">
                            <span class="text-sm font-heading font-semibold text-stone-700">Ringkasan Bulan Ini</span>
                            <span class="text-2xl font-heading font-bold gradient-text">Rp 0</span>
                        </div>
                        <div class="space-y-3">
                            <div class="flex items-center justify-between py-2.5 border-b border-stone-100">
                                <div class="flex items-center gap-2.5">
                                    <span class="w-8 h-8 bg-emerald-100 rounded-lg flex items-center justify-center">
                                        <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                    </span>
                                    <span class="text-sm text-stone-600">Menunggu pencatatan</span>
                                </div>
                                <span class="text-sm font-medium text-stone-400">—</span>
                            </div>
                        </div>
                        <div class="mt-5 pt-4 border-t border-stone-100">
                            <div class="grid grid-cols-3 gap-3">
                                <div class="bg-emerald-50 rounded-xl p-3 text-center card-hover cursor-pointer">
                                    <div class="flex justify-center mb-1">
                                        <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                    </div>
                                    <span class="text-xs font-medium text-emerald-700">Makanan</span>
                                </div>
                                <div class="bg-amber-50 rounded-xl p-3 text-center card-hover cursor-pointer">
                                    <div class="flex justify-center mb-1">
                                        <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 00-10.026 0 1.106 1.106 0 00-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12"/>
                                        </svg>
                                    </div>
                                    <span class="text-xs font-medium text-amber-700">Transportasi</span>
                                </div>
                                <div class="bg-emerald-50 rounded-xl p-3 text-center card-hover cursor-pointer">
                                    <div class="flex justify-center mb-1">
                                        <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18a8.967 8.967 0 00-6 2.292m0-14.25v14.25"/>
                                        </svg>
                                    </div>
                                    <span class="text-xs font-medium text-emerald-700">Tugas</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-20 px-4 relative bg-white">
        <div class="absolute inset-0 dot-grid opacity-[0.02] pointer-events-none"></div>
        <div class="max-w-6xl mx-auto">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                <div class="text-center reveal reveal-delay-1">
                    <p class="text-3xl md:text-4xl font-heading font-bold gradient-text" data-count-to="500">0</p>
                    <p class="text-sm text-stone-500 mt-1">Mahasiswa Aktif</p>
                </div>
                <div class="text-center reveal reveal-delay-2">
                    <p class="text-3xl md:text-4xl font-heading font-bold gradient-text">Rp 0</p>
                    <p class="text-sm text-stone-500 mt-1">Terkelola</p>
                </div>
                <div class="text-center reveal reveal-delay-3">
                    <p class="text-3xl md:text-4xl font-heading font-bold gradient-text" data-count-to="3">0</p>
                    <p class="text-sm text-stone-500 mt-1">Kategori Siap</p>
                </div>
                <div class="text-center reveal reveal-delay-4">
                    <p class="text-3xl md:text-4xl font-heading font-bold gradient-text">Gratis</p>
                    <p class="text-sm text-stone-500 mt-1">Selamanya</p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-24 px-4 relative bg-emerald-50/50">
        <div class="absolute inset-0 pointer-events-none">
            <div class="blob w-72 h-72 bg-emerald-200/15 absolute -bottom-20 left-10" style="animation-delay: -2s;"></div>
            <div class="blob w-56 h-56 bg-amber-200/10 absolute top-10 right-10" style="animation-delay: -6s;"></div>
        </div>
        <div class="max-w-6xl mx-auto relative">
            <div class="text-center mb-16">
                <span class="inline-flex items-center gap-2 text-sm font-medium text-emerald-700 bg-emerald-100 px-4 py-1.5 rounded-full border border-emerald-200/80 mb-4 reveal">
                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                    Cara Pakainya
                </span>
                <h2 class="text-3xl sm:text-4xl font-heading font-bold text-stone-900 tracking-tight reveal reveal-delay-1">Tiga Langkah <span class="gradient-text">Mudah</span></h2>
                <p class="mt-3 text-stone-500 text-lg reveal reveal-delay-1">Kelola pengeluaran tanpa ribet.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="text-center reveal reveal-delay-1">
                    <div class="w-16 h-16 bg-emerald-100 rounded-2xl flex items-center justify-center mx-auto mb-4 relative">
                        <span class="absolute -top-2 -right-2 w-6 h-6 bg-amber-400 rounded-full flex items-center justify-center text-white text-xs font-bold font-heading">1</span>
                        <svg class="w-7 h-7 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.75V12A2.25 2.25 0 014.5 9.75h15A2.25 2.25 0 0121.75 12v.75m-8.69-6.44l-2.12-2.12a1.5 1.5 0 00-1.061-.44H4.5A2.25 2.25 0 002.25 6v12a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9a2.25 2.25 0 00-2.25-2.25h-5.379a1.5 1.5 0 01-1.06-.44z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-heading font-semibold text-stone-900 mb-1">Buat Kategori</h3>
                    <p class="text-stone-500 text-sm max-w-xs mx-auto">Tentukan kategori pengeluaran sesuai kebutuhanmu: Makanan, Transportasi, Tugas, atau buat sendiri.</p>
                </div>
                <div class="text-center reveal reveal-delay-2">
                    <div class="w-16 h-16 bg-amber-100 rounded-2xl flex items-center justify-center mx-auto mb-4 relative">
                        <span class="absolute -top-2 -right-2 w-6 h-6 bg-amber-400 rounded-full flex items-center justify-center text-white text-xs font-bold font-heading">2</span>
                        <svg class="w-7 h-7 text-amber-700" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L6.832 19.82a4.5 4.5 0 01-1.897 1.13l-2.685.8.8-2.685a4.5 4.5 0 011.13-1.897L16.863 4.487zm0 0L19.5 7.125"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-heading font-semibold text-stone-900 mb-1">Catat Pengeluaran</h3>
                    <p class="text-stone-500 text-sm max-w-xs mx-auto">Setiap kali beli sesuatu, langsung catat. Pilih kategori, masukkan nominal, selesai.</p>
                </div>
                <div class="text-center reveal reveal-delay-3">
                    <div class="w-16 h-16 bg-emerald-100 rounded-2xl flex items-center justify-center mx-auto mb-4 relative">
                        <span class="absolute -top-2 -right-2 w-6 h-6 bg-amber-400 rounded-full flex items-center justify-center text-white text-xs font-bold font-heading">3</span>
                        <svg class="w-7 h-7 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-heading font-semibold text-stone-900 mb-1">Pantau & Evaluasi</h3>
                    <p class="text-stone-500 text-sm max-w-xs mx-auto">Lihat total pengeluaran per bulan. Evaluasi kebiasaan belanjamu jadi lebih bijak.</p>
                </div>
            </div>
        </div>
    </section>

    <section id="features" class="py-24 px-4 relative bg-white">
        <div class="absolute inset-0 dot-grid opacity-[0.02] pointer-events-none"></div>
        <div class="max-w-6xl mx-auto relative">
            <div class="text-center mb-16">
                <span class="inline-flex items-center gap-2 text-sm font-medium text-emerald-700 bg-emerald-50 px-4 py-1.5 rounded-full border border-emerald-200/80 mb-4 reveal">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                    Kenapa My Duit Gwe?
                </span>
                <h2 class="text-3xl sm:text-4xl font-heading font-bold text-stone-900 tracking-tight reveal reveal-delay-1">Catat, Pantau, <span class="gradient-text">Kendalikan</span></h2>
                <p class="mt-3 text-stone-500 text-lg reveal reveal-delay-1">Kamu tahu ke mana uang jajanmu pergi.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div data-tilt class="bg-white rounded-2xl border border-stone-200/80 p-8 card-hover cursor-pointer reveal reveal-delay-1 relative group">
                    <div class="absolute top-0 left-0 right-0 h-1 bg-emerald-500 rounded-t-2xl opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    <div class="w-11 h-11 bg-emerald-100 rounded-xl flex items-center justify-center mb-5">
                        <svg class="w-6 h-6 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-heading font-bold text-stone-900 mb-2">Catat Cepat</h3>
                    <p class="text-stone-500 leading-relaxed text-sm">Tambah pengeluaran dalam hitungan detik. Pilih kategori, masukkan nominal, selesai.</p>
                </div>
                <div data-tilt class="bg-white rounded-2xl border border-stone-200/80 p-8 card-hover cursor-pointer reveal reveal-delay-2 relative group">
                    <div class="absolute top-0 left-0 right-0 h-1 bg-amber-400 rounded-t-2xl opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    <div class="w-11 h-11 bg-amber-100 rounded-xl flex items-center justify-center mb-5">
                        <svg class="w-6 h-6 text-amber-700" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12.75V12A2.25 2.25 0 014.5 9.75h15A2.25 2.25 0 0121.75 12v.75m-8.69-6.44l-2.12-2.12a1.5 1.5 0 00-1.061-.44H4.5A2.25 2.25 0 002.25 6v12a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9a2.25 2.25 0 00-2.25-2.25h-5.379a1.5 1.5 0 01-1.06-.44z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-heading font-bold text-stone-900 mb-2">Kategori Custom</h3>
                    <p class="text-stone-500 leading-relaxed text-sm">Buat kategori sendiri sesuai kebutuhan. Makanan, transportasi, tugas, atau apapun.</p>
                </div>
                <div data-tilt class="bg-white rounded-2xl border border-stone-200/80 p-8 card-hover cursor-pointer reveal reveal-delay-3 relative group">
                    <div class="absolute top-0 left-0 right-0 h-1 bg-emerald-500 rounded-t-2xl opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    <div class="w-11 h-11 bg-emerald-100 rounded-xl flex items-center justify-center mb-5">
                        <svg class="w-6 h-6 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z"/>
                        </svg>
                    </div>
                    <h3 class="text-lg font-heading font-bold text-stone-900 mb-2">Riwayat Lengkap</h3>
                    <p class="text-stone-500 leading-relaxed text-sm">Lihat semua riwayat pengeluaran dalam satu tabel. Gampang dilacak dan dievaluasi.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="py-20 px-4 relative bg-emerald-50/50">
        <div class="max-w-4xl mx-auto">
            <div class="text-center mb-12">
                <span class="inline-flex items-center gap-2 text-sm font-medium text-amber-700 bg-amber-50 px-4 py-1.5 rounded-full border border-amber-200/80 mb-4 reveal">
                    <svg class="w-4 h-4 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.133a1.14 1.14 0 01.865-.501 48.172 48.172 0 003.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z"/>
                    </svg>
                    Kata Mereka
                </span>
                <h2 class="text-3xl sm:text-4xl font-heading font-bold text-stone-900 tracking-tight reveal reveal-delay-1">Apa Kata <span class="gradient-text">Mahasiswa</span>?</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-white rounded-2xl border border-stone-200/80 p-6 card-hover reveal reveal-delay-1">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-10 h-10 bg-emerald-100 rounded-xl flex items-center justify-center">
                            <span class="text-sm font-bold text-emerald-700 font-heading">A</span>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-stone-800">Dimas Ogik</p>
                            <p class="text-xs text-stone-400">Anak IT banget deh</p>
                        </div>
                    </div>
                    <p class="text-sm text-stone-600 leading-relaxed">"Dulu uang jajan selalu habis tanpa jejak. Sekarang bisa lihat sendiri ke mana aja perginya. Aplikasi ini ngebantu banget! luv deh sama developernya"</p>
                    <div class="flex items-center gap-0.5 mt-3">
                        <svg class="w-4 h-4 text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <svg class="w-4 h-4 text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <svg class="w-4 h-4 text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <svg class="w-4 h-4 text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <svg class="w-4 h-4 text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    </div>
                </div>
                <div class="bg-white rounded-2xl border border-stone-200/80 p-6 card-hover reveal reveal-delay-2">
                    <div class="flex items-center gap-3 mb-3">
                        <div class="w-10 h-10 bg-amber-100 rounded-xl flex items-center justify-center">
                            <span class="text-sm font-bold text-amber-700 font-heading">S</span>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-stone-800">Bubub Gweh</p>
                            <p class="text-xs text-stone-400">Telkom University</p>
                        </div>
                    </div>
                    <p class="text-sm text-stone-600 leading-relaxed">"UI-nya enak diliat, nggak pusing kayak spreadsheet. Langsung kebiasaan catat pemasukan jadi lebih tertib."</p>
                    <div class="flex items-center gap-0.5 mt-3">
                        <svg class="w-4 h-4 text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <svg class="w-4 h-4 text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <svg class="w-4 h-4 text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <svg class="w-4 h-4 text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        <svg class="w-4 h-4 text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-20 px-4 relative overflow-hidden bg-gradient-to-br from-emerald-700 via-emerald-800 to-stone-900">
        <div class="absolute inset-0 pointer-events-none">
            <div class="blob w-96 h-96 bg-emerald-400/10 absolute -top-32 -right-32"></div>
            <div class="blob w-80 h-80 bg-amber-400/10 absolute -bottom-20 -left-20" style="animation-delay: -4s;"></div>
            <div class="dot-grid absolute inset-0 opacity-[0.04]"></div>
        </div>
        <div class="max-w-3xl mx-auto text-center relative z-10">
            <div class="reveal-scale">
                <div class="inline-flex items-center justify-center w-16 h-16 bg-amber-400/20 rounded-2xl mb-6">
                    <svg class="w-8 h-8 text-amber-300" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <h2 class="text-3xl sm:text-4xl font-heading font-bold text-white tracking-tight mb-3">Siap Kelola Uang Jajanmu?</h2>
                <p class="text-emerald-200 text-lg mb-8">Mulai catat pengeluaran sekarang, gratis selamanya.</p>
                <a href="{{ route('dashboard') }}"
                   class="ripple-btn inline-flex items-center gap-2 bg-gradient-to-r from-amber-400 to-amber-500 text-white px-8 py-3.5 rounded-xl font-heading font-bold text-lg hover:from-amber-500 hover:to-amber-600 transition-all duration-200 btn-press cta-glow cursor-pointer shadow-xl">
                    Mulai Sekarang
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                    </svg>
                </a>
            </div>
        </div>
        <svg class="absolute top-0 left-0 w-full h-16 text-emerald-50/50" viewBox="0 0 1440 64" preserveAspectRatio="none" fill="currentColor">
            <path d="M0,64 C360,20 720,64 1440,20 L1440,0 L0,0 Z"/>
        </svg>
    </section>
</main>

<footer class="bg-emerald-900 text-emerald-200 relative">
    <div class="absolute top-0 left-0 right-0 h-px bg-gradient-to-r from-transparent via-amber-400/40 to-transparent"></div>
    <div class="max-w-6xl mx-auto px-4 py-12">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <div class="md:col-span-2 reveal">
                <div class="flex items-center gap-2.5 mb-4">
                    <img src="{{ asset('img/logo_app.png') }}" alt="My Duit Gwe" class="w-10 h-10 rounded-xl">
                    <span class="text-xl font-heading font-bold text-white tracking-tight">My Duit Gwe</span>
                </div>
                <p class="text-emerald-300 text-sm leading-relaxed max-w-sm">Aplikasi pencatat pengeluaran untuk mahasiswa. Pantau uang jajan, kendalikan keuangan, tanpa ribet.</p>
            </div>
            <div class="reveal reveal-delay-1">
                <h4 class="text-sm font-heading font-semibold text-white mb-4">Fitur</h4>
                <ul class="space-y-2.5">
                    <li><a href="{{ route('dashboard') }}" class="text-sm text-emerald-300 hover:text-white transition-colors cursor-pointer">Dashboard</a></li>
                    <li><a href="{{ route('dashboard') }}" class="text-sm text-emerald-300 hover:text-white transition-colors cursor-pointer">Catat Pengeluaran</a></li>
                    <li><a href="{{ route('dashboard') }}" class="text-sm text-emerald-300 hover:text-white transition-colors cursor-pointer">Atur Kategori</a></li>
                </ul>
            </div>
            <div class="reveal reveal-delay-2">
                <h4 class="text-sm font-heading font-semibold text-white mb-4">Tentang</h4>
                <ul class="space-y-2.5">
                    <li><span class="text-sm text-emerald-300">Tugas Cloud Computing</span></li>
                    <li><span class="text-sm text-emerald-300">Telkom University</span></li>
                    <li><span class="text-sm text-emerald-300">2026</span></li>
                </ul>
            </div>
        </div>
        <div class="mt-10 pt-6 border-t border-emerald-800 flex flex-col sm:flex-row items-center justify-between gap-4">
            <p class="text-sm text-emerald-400">&copy; {{ date('Y') }} My Duit Gwe. Dibangun dengan hati oleh mahasiswa Tel-U.</p>
            <div class="flex items-center gap-3">
                <span class="text-xs text-emerald-500">Built with love to rupiah</span>
            </div>
        </div>
    </div>
</footer>
@endsection

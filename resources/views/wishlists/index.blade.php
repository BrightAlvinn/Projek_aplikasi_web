@extends('layouts.app')

@section('title', 'Wishlist & Target Impian')
@section('page_title', 'Wishlist & Target Impian')

@section('content')

    @php
        $categoryStyles = [
            'Liburan' => ['bg' => 'bg-sky-50 dark:bg-sky-950/40', 'text' => 'text-sky-600 dark:text-sky-400', 'border' => 'border-sky-200 dark:border-sky-800/60', 'dot' => 'bg-sky-500'],
            'Barang & Gadget' => ['bg' => 'bg-violet-50 dark:bg-violet-950/40', 'text' => 'text-violet-600 dark:text-violet-400', 'border' => 'border-violet-200 dark:border-violet-800/60', 'dot' => 'bg-violet-500'],
            'Kendaraan' => ['bg' => 'bg-amber-50 dark:bg-amber-950/40', 'text' => 'text-amber-600 dark:text-amber-400', 'border' => 'border-amber-200 dark:border-amber-800/60', 'dot' => 'bg-amber-500'],
            'Pendidikan' => ['bg' => 'bg-indigo-50 dark:bg-indigo-950/40', 'text' => 'text-indigo-600 dark:text-indigo-400', 'border' => 'border-indigo-200 dark:border-indigo-800/60', 'dot' => 'bg-indigo-500'],
            'Dana Darurat' => ['bg' => 'bg-emerald-50 dark:bg-emerald-950/40', 'text' => 'text-emerald-600 dark:text-emerald-400', 'border' => 'border-emerald-200 dark:border-emerald-800/60', 'dot' => 'bg-emerald-500'],
            'Lainnya' => ['bg' => 'bg-slate-100 dark:bg-slate-800', 'text' => 'text-slate-600 dark:text-slate-300', 'border' => 'border-slate-200 dark:border-slate-700', 'dot' => 'bg-slate-500'],
        ];

        $overallPct = $totalActiveTarget > 0
            ? min(100, round(($totalActiveSaved / $totalActiveTarget) * 100, 1))
            : 0;
    @endphp

    @if (isset($errors) && $errors->any())
        <div class="bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800 text-rose-700 dark:text-rose-300 px-4 py-3 rounded-2xl text-xs sm:text-sm flex items-center justify-between shadow-xs">
            <span>{{ $errors->first() }}</span>
            <button type="button" onclick="this.parentElement.remove()" class="font-bold text-sm">&times;</button>
        </div>
    @endif

    <!-- ======================================================== -->
    <!-- 1. HEADER HALAMAN & RINGKASAN TOTAL WISHLIST AKTIF       -->
    <!-- ======================================================== -->
    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-xs p-5 sm:p-6 space-y-5 transition-colors">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-start gap-3.5">
                <div class="w-11 h-11 rounded-2xl bg-[#4ABDAC]/15 text-[#4ABDAC] flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-base sm:text-lg font-extrabold font-heading text-slate-900 dark:text-white tracking-tight">Perencanaan &amp; Prediksi Target Impian</h2>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">
                        Rencanakan target tabungan impian Anda, pantau progres dana terkumpul secara mandiri, dan dapatkan simulasi sisihan otomatis.
                    </p>
                </div>
            </div>

            <button type="button" onclick="openCreateWishlistModal()"
                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-[#4ABDAC] hover:bg-[#3ca092] text-white text-xs sm:text-sm font-bold shadow-md shadow-[#4ABDAC]/20 transition shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                </svg>
                <span>+ Tambah Wishlist</span>
            </button>
        </div>

        <!-- 4 Summary Metrics Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5 pt-2 border-t border-slate-100 dark:border-slate-800">
            <!-- Total Nilai Wishlist Aktif -->
            <div class="p-4 rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200/80 dark:border-slate-800">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Nilai Wishlist Aktif</span>
                <p class="text-lg sm:text-xl font-extrabold text-slate-900 dark:text-white mt-1">
                    Rp {{ number_format($totalActiveTarget, 0, ',', '.') }}
                </p>
                <p class="text-[11px] text-slate-400 dark:text-slate-500 mt-0.5">{{ $activeCount }} target sedang berjalan</p>
            </div>

            <!-- Dana Terkumpul Aktif -->
            <div class="p-4 rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200/80 dark:border-slate-800">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Terkumpul (Aktif)</span>
                <p class="text-lg sm:text-xl font-extrabold text-[#4ABDAC] mt-1">
                    Rp {{ number_format($totalActiveSaved, 0, ',', '.') }}
                </p>
                <p class="text-[11px] text-slate-400 dark:text-slate-500 mt-0.5">{{ $overallPct }}% dari target aktif &bull; Sisa Rp {{ number_format($totalActiveRemaining, 0, ',', '.') }}</p>
            </div>

            <!-- Rata-rata Surplus Bulanan (Acuan Insight) -->
            <div class="p-4 rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200/80 dark:border-slate-800">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Rata-rata Surplus / Bln</span>
                <p class="text-lg sm:text-xl font-extrabold {{ $avgMonthlyNet >= 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }} mt-1">
                    Rp {{ number_format($avgMonthlyNet, 0, ',', '.') }}
                </p>
                <p class="text-[11px] text-slate-400 dark:text-slate-500 mt-0.5">Arus kas net rata-rata 3 bln terakhir</p>
            </div>

            <!-- Target Tercapai -->
            <div class="p-4 rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200/80 dark:border-slate-800">
                <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400">Target Tercapai</span>
                <p class="text-lg sm:text-xl font-extrabold text-amber-500 mt-1">
                    {{ $achievedCount }} <span class="text-xs font-bold text-slate-400">/ {{ $totalWishlistsCount }} wishlist</span>
                </p>
                <p class="text-[11px] text-slate-400 dark:text-slate-500 mt-0.5">Total terkumpul: Rp {{ number_format($totalSavedAll, 0, ',', '.') }}</p>
            </div>
        </div>
    </div>

    <!-- ======================================================== -->
    <!-- 2. FILTER BERDASARKAN KATEGORI & STATUS                  -->
    <!-- ======================================================== -->
    <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200 dark:border-slate-800 shadow-xs p-4 flex flex-col lg:flex-row lg:items-center justify-between gap-3 transition-colors">
        <!-- Category Pills -->
        <div class="flex items-center gap-2 overflow-x-auto pb-1 lg:pb-0">
            <a href="{{ route('wishlists.index', array_filter(['status' => $selectedStatus])) }}"
                class="shrink-0 inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl text-xs font-bold transition border {{ $selectedCategory === '' ? 'bg-[#4ABDAC] text-white border-[#4ABDAC] shadow-xs' : 'bg-slate-50 dark:bg-slate-800 text-slate-600 dark:text-slate-300 border-slate-200 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-700' }}">
                <span>Semua</span>
                <span class="px-1.5 py-0.2 rounded-md text-[10px] {{ $selectedCategory === '' ? 'bg-white/25 text-white' : 'bg-slate-200 dark:bg-slate-700 text-slate-600 dark:text-slate-300' }}">
                    {{ $totalWishlistsCount }}
                </span>
            </a>

            @foreach ($categories as $cat)
                @php $catCount = $categoryCounts->get($cat, 0); @endphp
                <a href="{{ route('wishlists.index', array_filter(['kategori' => $cat, 'status' => $selectedStatus])) }}"
                    class="shrink-0 inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl text-xs font-bold transition border {{ $selectedCategory === $cat ? 'bg-[#4ABDAC] text-white border-[#4ABDAC] shadow-xs' : 'bg-slate-50 dark:bg-slate-800 text-slate-600 dark:text-slate-300 border-slate-200 dark:border-slate-700 hover:bg-slate-100 dark:hover:bg-slate-700' }}">
                    <span>{{ $cat }}</span>
                    @if ($catCount > 0)
                        <span class="px-1.5 py-0.2 rounded-md text-[10px] {{ $selectedCategory === $cat ? 'bg-white/25 text-white' : 'bg-slate-200 dark:bg-slate-700 text-slate-600 dark:text-slate-300' }}">
                            {{ $catCount }}
                        </span>
                    @endif
                </a>
            @endforeach
        </div>

        <!-- Status Filter -->
        <div class="flex items-center gap-1.5 p-1 bg-slate-100 dark:bg-slate-800 rounded-xl border border-slate-200 dark:border-slate-700 text-xs font-bold shrink-0 self-start lg:self-auto">
            <a href="{{ route('wishlists.index', array_filter(['kategori' => $selectedCategory])) }}"
                class="px-3 py-1 rounded-lg transition {{ $selectedStatus === '' ? 'bg-white dark:bg-slate-700 text-slate-900 dark:text-white shadow-2xs' : 'text-slate-500 dark:text-slate-400 hover:text-slate-800' }}">
                Semua Status
            </a>
            <a href="{{ route('wishlists.index', array_filter(['kategori' => $selectedCategory, 'status' => 'berjalan'])) }}"
                class="px-3 py-1 rounded-lg transition {{ $selectedStatus === 'berjalan' ? 'bg-white dark:bg-slate-700 text-[#4ABDAC] shadow-2xs' : 'text-slate-500 dark:text-slate-400 hover:text-slate-800' }}">
                Berjalan
            </a>
            <a href="{{ route('wishlists.index', array_filter(['kategori' => $selectedCategory, 'status' => 'tercapai'])) }}"
                class="px-3 py-1 rounded-lg transition {{ $selectedStatus === 'tercapai' ? 'bg-white dark:bg-slate-700 text-emerald-600 dark:text-emerald-400 shadow-2xs' : 'text-slate-500 dark:text-slate-400 hover:text-slate-800' }}">
                Tercapai
            </a>
        </div>
    </div>

    <!-- ======================================================== -->
    <!-- 3. GRID CARD DAFTAR WISHLIST                             -->
    <!-- ======================================================== -->
    @if ($wishlists->isEmpty())
        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-dashed border-slate-300 dark:border-slate-800 p-10 sm:p-14 text-center space-y-3">
            <div class="w-14 h-14 rounded-2xl bg-[#4ABDAC]/10 text-[#4ABDAC] flex items-center justify-center mx-auto">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                </svg>
            </div>
            <h3 class="text-base font-extrabold text-slate-900 dark:text-white">
                @if ($selectedCategory !== '' || $selectedStatus !== '')
                    Tidak ada wishlist yang cocok dengan filter
                @else
                    Belum ada target wishlist
                @endif
            </h3>
            <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 max-w-md mx-auto">
                @if ($selectedCategory !== '' || $selectedStatus !== '')
                    Coba ubah filter kategori atau status, atau buat wishlist baru sekarang.
                @else
                    Mulai catat impian Anda seperti Liburan, Gadget baru, Kendaraan, atau Dana Darurat untuk melihat simulasi tabungan otomatis.
                @endif
            </p>
            <div class="pt-2">
                <button type="button" onclick="openCreateWishlistModal()" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#4ABDAC] hover:bg-[#3ca092] text-white text-xs font-bold shadow-md shadow-[#4ABDAC]/20 transition">
                    <span>+ Buat Wishlist Pertama</span>
                </button>
            </div>
        </div>
    @else
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
            @foreach ($wishlists as $wishlist)
                @php
                    $proj = $wishlist->projection;
                    $style = $categoryStyles[$wishlist->kategori] ?? $categoryStyles['Lainnya'];
                    $isAchieved = $wishlist->status === 'tercapai' || $proj['sisa_dana'] <= 0;

                    $insightBadgeClass = match ($proj['insight_level']) {
                        'tercapai' => 'bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-400 border-emerald-200 dark:border-emerald-800',
                        'ringan' => 'bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-400 border-emerald-200 dark:border-emerald-800',
                        'realistis' => 'bg-amber-50 dark:bg-amber-950/40 text-amber-700 dark:text-amber-400 border-amber-200 dark:border-amber-800',
                        default => 'bg-rose-50 dark:bg-rose-950/40 text-rose-700 dark:text-rose-400 border-rose-200 dark:border-rose-800',
                    };
                @endphp

                <div class="bg-white dark:bg-slate-900 rounded-2xl border {{ $isAchieved ? 'border-emerald-300 dark:border-emerald-800/80' : 'border-slate-200 dark:border-slate-800' }} shadow-xs hover:shadow-md transition flex flex-col justify-between p-5 space-y-4">
                    <!-- Top: Badge Kategori + Countdown & Status -->
                    <div class="space-y-3">
                        <div class="flex items-center justify-between gap-2 flex-wrap">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold border {{ $style['bg'] }} {{ $style['text'] }} {{ $style['border'] }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $style['dot'] }}"></span>
                                <span>{{ $wishlist->kategori }}</span>
                            </span>

                            @if ($isAchieved)
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-extrabold bg-emerald-50 dark:bg-emerald-950/50 text-emerald-600 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-800">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    <span>Tercapai</span>
                                </span>
                            @elseif ($proj['is_overdue'])
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-rose-50 dark:bg-rose-950/50 text-rose-600 dark:text-rose-400 border border-rose-200 dark:border-rose-800">
                                    <span>Lewat Tenggat</span>
                                </span>
                            @elseif ($proj['is_due_today'])
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-amber-50 dark:bg-amber-950/50 text-amber-600 dark:text-amber-400 border border-amber-200 dark:border-amber-800">
                                    <span>Target Hari Ini</span>
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-700" title="{{ $proj['sisa_minggu'] }} minggu / {{ $proj['sisa_bulan'] }} bulan">
                                    <svg class="w-3 h-3 text-[#4ABDAC]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <span>{{ $proj['sisa_hari'] }} hari lagi</span>
                                </span>
                            @endif
                        </div>

                        <!-- Nama Wishlist & Harga Target -->
                        <div>
                            <h3 class="text-base font-extrabold text-slate-900 dark:text-white leading-snug">
                                {{ $wishlist->nama_wishlist }}
                            </h3>
                            <div class="flex items-center justify-between gap-2 mt-1 text-xs text-slate-500 dark:text-slate-400">
                                <span>Target: <strong class="text-slate-800 dark:text-slate-200">Rp {{ number_format((float) $wishlist->harga_target, 0, ',', '.') }}</strong></span>
                                <span class="text-[11px]">{{ $wishlist->tanggal_target ? $wishlist->tanggal_target->isoFormat('D MMM Y') : '-' }}</span>
                            </div>
                        </div>

                        <!-- Progress Bar Persentase Dana Terkumpul -->
                        <div class="space-y-1.5">
                            <div class="flex items-center justify-between text-xs">
                                <span class="font-bold {{ $isAchieved ? 'text-emerald-600 dark:text-emerald-400' : 'text-[#4ABDAC]' }}">
                                    Rp {{ number_format((float) $wishlist->dana_terkumpul, 0, ',', '.') }} terkumpul
                                </span>
                                <span class="font-extrabold text-slate-700 dark:text-slate-200">{{ $proj['persentase'] }}%</span>
                            </div>
                            <div class="w-full h-2.5 bg-slate-100 dark:bg-slate-800 rounded-full overflow-hidden">
                                <div class="h-full rounded-full transition-all duration-500 {{ $isAchieved ? 'bg-emerald-500' : 'bg-[#4ABDAC]' }}" style="width: {{ max(3, $proj['persentase']) }}%"></div>
                            </div>
                            @if (!$isAchieved)
                                <div class="flex items-center justify-between text-[11px] text-slate-400 dark:text-slate-500">
                                    <span>Sisa kebutuhan: <strong class="text-slate-600 dark:text-slate-300">Rp {{ number_format($proj['sisa_dana'], 0, ',', '.') }}</strong></span>
                                    @if ($proj['sisa_hari'] > 0)
                                        <span>{{ $proj['sisa_minggu'] }} mgg &bull; {{ $proj['sisa_bulan'] }} bln</span>
                                    @endif
                                </div>
                            @endif
                        </div>

                        <!-- Box Rincian Rekomendasi Sisihan (Harian / Mingguan / Bulanan) + Insight -->
                        <div class="p-3.5 rounded-xl bg-slate-50 dark:bg-slate-800/70 border border-slate-100 dark:border-slate-800 space-y-2.5">
                            <div class="flex items-center justify-between gap-2">
                                <span class="text-[11px] font-extrabold uppercase tracking-wider text-slate-500 dark:text-slate-400">Rekomendasi Sisihan</span>
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-extrabold border {{ $insightBadgeClass }}">
                                    {{ $proj['insight_label'] }}
                                </span>
                            </div>

                            @if (!$isAchieved)
                                <div class="grid grid-cols-3 gap-2 text-center">
                                    <div class="p-2 rounded-lg bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800">
                                        <span class="block text-[10px] text-slate-400 font-semibold">Per Hari</span>
                                        <span class="block text-xs font-extrabold text-slate-800 dark:text-slate-100 mt-0.5 truncate" title="Rp {{ number_format($proj['rekomendasi_harian'], 0, ',', '.') }}">
                                            Rp {{ number_format($proj['rekomendasi_harian'], 0, ',', '.') }}
                                        </span>
                                    </div>
                                    <div class="p-2 rounded-lg bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800">
                                        <span class="block text-[10px] text-slate-400 font-semibold">Per Minggu</span>
                                        <span class="block text-xs font-extrabold text-slate-800 dark:text-slate-100 mt-0.5 truncate" title="Rp {{ number_format($proj['rekomendasi_mingguan'], 0, ',', '.') }}">
                                            Rp {{ number_format($proj['rekomendasi_mingguan'], 0, ',', '.') }}
                                        </span>
                                    </div>
                                    <div class="p-2 rounded-lg bg-white dark:bg-slate-900 border border-slate-100 dark:border-slate-800">
                                        <span class="block text-[10px] text-slate-400 font-semibold">Per Bulan</span>
                                        <span class="block text-xs font-extrabold text-[#4ABDAC] mt-0.5 truncate" title="Rp {{ number_format($proj['rekomendasi_bulanan'], 0, ',', '.') }}">
                                            Rp {{ number_format($proj['rekomendasi_bulanan'], 0, ',', '.') }}
                                        </span>
                                    </div>
                                </div>
                            @endif

                            <p class="text-[11px] leading-relaxed text-slate-500 dark:text-slate-400">
                                {{ $proj['insight_message'] }}
                            </p>
                        </div>
                    </div>

                    <!-- Bottom Actions: Update Tabungan, Edit, Hapus -->
                    <div class="pt-3 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between gap-2">
                        <button type="button"
                            onclick="openSavingModal({{ $wishlist->id }}, '{{ addslashes($wishlist->nama_wishlist) }}', {{ (int) $wishlist->harga_target }}, {{ (int) $wishlist->dana_terkumpul }})"
                            class="flex-1 inline-flex items-center justify-center gap-1.5 px-3 py-2 rounded-xl text-xs font-bold transition {{ $isAchieved ? 'bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-400 hover:bg-emerald-100 border border-emerald-200 dark:border-emerald-800' : 'bg-[#4ABDAC] hover:bg-[#3ca092] text-white shadow-xs' }}">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                            </svg>
                            <span>Update Tabungan</span>
                        </button>

                        <div class="flex items-center gap-1 shrink-0">
                            <button type="button"
                                onclick="openEditWishlistModal({{ $wishlist->id }}, '{{ addslashes($wishlist->nama_wishlist) }}', '{{ $wishlist->kategori }}', {{ (int) $wishlist->harga_target }}, {{ (int) $wishlist->dana_terkumpul }}, '{{ $wishlist->tanggal_target ? $wishlist->tanggal_target->format('Y-m-d') : '' }}')"
                                class="p-2 rounded-xl text-slate-500 hover:text-[#4ABDAC] hover:bg-slate-100 dark:hover:bg-slate-800 transition" title="Edit Wishlist">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                                </svg>
                            </button>

                            <form action="{{ route('wishlists.destroy', $wishlist) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="button" onclick="confirmDeleteWishlist(this, '{{ addslashes($wishlist->nama_wishlist) }}')"
                                    class="p-2 rounded-xl text-slate-400 hover:text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-950/40 transition" title="Hapus Wishlist">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <!-- ======================================================== -->
    <!-- MODAL 1: TAMBAH WISHLIST BARU                            -->
    <!-- ======================================================== -->
    <div id="createWishlistModal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
        <div class="bg-white dark:bg-slate-900 rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-200 dark:border-slate-800 space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 dark:border-slate-800 pb-3">
                <h3 class="text-base font-extrabold text-slate-900 dark:text-white">Tambah Wishlist Baru</h3>
                <button type="button" onclick="closeCreateWishlistModal()" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 font-bold text-lg">&times;</button>
            </div>

            <form method="POST" action="{{ route('wishlists.store') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="create_nama_wishlist" class="block text-xs font-bold text-slate-600 dark:text-slate-400 mb-1.5 uppercase tracking-wider">Nama Wishlist</label>
                    <input type="text" id="create_nama_wishlist" name="nama_wishlist" required placeholder="Misal: Liburan ke Bali, Laptop Baru..."
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-xs sm:text-sm font-medium text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-[#4ABDAC] transition">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label for="create_kategori" class="block text-xs font-bold text-slate-600 dark:text-slate-400 mb-1.5 uppercase tracking-wider">Kategori</label>
                        <select id="create_kategori" name="kategori" required
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-xs sm:text-sm font-medium text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-[#4ABDAC] transition">
                            @foreach ($categories as $cat)
                                <option value="{{ $cat }}">{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="create_tanggal_target" class="block text-xs font-bold text-slate-600 dark:text-slate-400 mb-1.5 uppercase tracking-wider">Tanggal Target</label>
                        <input type="date" id="create_tanggal_target" name="tanggal_target" required min="{{ date('Y-m-d') }}" value="{{ date('Y-m-d', strtotime('+3 months')) }}"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-xs sm:text-sm font-medium text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-[#4ABDAC] transition">
                    </div>
                </div>

                <div>
                    <label for="create_harga_target" class="block text-xs font-bold text-slate-600 dark:text-slate-400 mb-1.5 uppercase tracking-wider">Harga Target (Rp)</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 font-bold text-xs">Rp</span>
                        <input type="text" id="create_harga_target" inputmode="numeric" autocomplete="off" required placeholder="5.000.000"
                            data-rupiah-input data-rupiah-target="create_harga_target_value"
                            class="w-full pl-10 pr-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-sm font-bold text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-[#4ABDAC] transition">
                        <input type="hidden" id="create_harga_target_value" name="harga_target">
                    </div>
                </div>

                <div>
                    <label for="create_dana_terkumpul" class="block text-xs font-bold text-slate-600 dark:text-slate-400 mb-1.5 uppercase tracking-wider">Dana Awal Terkumpul (Opsional)</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 font-bold text-xs">Rp</span>
                        <input type="text" id="create_dana_terkumpul" inputmode="numeric" autocomplete="off" value="0" placeholder="0"
                            data-rupiah-input data-rupiah-target="create_dana_terkumpul_value"
                            class="w-full pl-10 pr-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-sm font-bold text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-[#4ABDAC] transition">
                        <input type="hidden" id="create_dana_terkumpul_value" name="dana_terkumpul" value="0">
                    </div>
                </div>

                <div class="pt-2 flex items-center justify-end gap-2">
                    <button type="button" onclick="closeCreateWishlistModal()" class="px-4 py-2 rounded-xl text-xs font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition">Batal</button>
                    <button type="submit" class="px-5 py-2.5 bg-[#4ABDAC] hover:bg-[#3ca092] text-white text-xs font-bold rounded-xl shadow-md shadow-[#4ABDAC]/20 transition">Simpan Wishlist</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ======================================================== -->
    <!-- MODAL 2: EDIT WISHLIST                                   -->
    <!-- ======================================================== -->
    <div id="editWishlistModal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
        <div class="bg-white dark:bg-slate-900 rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-200 dark:border-slate-800 space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 dark:border-slate-800 pb-3">
                <h3 class="text-base font-extrabold text-slate-900 dark:text-white">Edit Wishlist</h3>
                <button type="button" onclick="closeEditWishlistModal()" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 font-bold text-lg">&times;</button>
            </div>

            <form id="editWishlistForm" method="POST" action="" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="edit_nama_wishlist" class="block text-xs font-bold text-slate-600 dark:text-slate-400 mb-1.5 uppercase tracking-wider">Nama Wishlist</label>
                    <input type="text" id="edit_nama_wishlist" name="nama_wishlist" required
                        class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-xs sm:text-sm font-medium text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-[#4ABDAC] transition">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label for="edit_kategori" class="block text-xs font-bold text-slate-600 dark:text-slate-400 mb-1.5 uppercase tracking-wider">Kategori</label>
                        <select id="edit_kategori" name="kategori" required
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-xs sm:text-sm font-medium text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-[#4ABDAC] transition">
                            @foreach ($categories as $cat)
                                <option value="{{ $cat }}">{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="edit_tanggal_target" class="block text-xs font-bold text-slate-600 dark:text-slate-400 mb-1.5 uppercase tracking-wider">Tanggal Target</label>
                        <input type="date" id="edit_tanggal_target" name="tanggal_target" required
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-xs sm:text-sm font-medium text-slate-800 dark:text-slate-200 focus:outline-none focus:ring-2 focus:ring-[#4ABDAC] transition">
                    </div>
                </div>

                <div>
                    <label for="edit_harga_target" class="block text-xs font-bold text-slate-600 dark:text-slate-400 mb-1.5 uppercase tracking-wider">Harga Target (Rp)</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 font-bold text-xs">Rp</span>
                        <input type="text" id="edit_harga_target" inputmode="numeric" autocomplete="off" required
                            data-rupiah-input data-rupiah-target="edit_harga_target_value"
                            class="w-full pl-10 pr-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-sm font-bold text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-[#4ABDAC] transition">
                        <input type="hidden" id="edit_harga_target_value" name="harga_target">
                    </div>
                </div>

                <div>
                    <label for="edit_dana_terkumpul" class="block text-xs font-bold text-slate-600 dark:text-slate-400 mb-1.5 uppercase tracking-wider">Dana Terkumpul (Rp)</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 font-bold text-xs">Rp</span>
                        <input type="text" id="edit_dana_terkumpul" inputmode="numeric" autocomplete="off" required
                            data-rupiah-input data-rupiah-target="edit_dana_terkumpul_value"
                            class="w-full pl-10 pr-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-sm font-bold text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-[#4ABDAC] transition">
                        <input type="hidden" id="edit_dana_terkumpul_value" name="dana_terkumpul">
                    </div>
                </div>

                <div class="pt-2 flex items-center justify-end gap-2">
                    <button type="button" onclick="closeEditWishlistModal()" class="px-4 py-2 rounded-xl text-xs font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition">Batal</button>
                    <button type="submit" class="px-5 py-2.5 bg-[#4ABDAC] hover:bg-[#3ca092] text-white text-xs font-bold rounded-xl shadow-md shadow-[#4ABDAC]/20 transition">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- ======================================================== -->
    <!-- MODAL 3: UPDATE TABUNGAN (TAMBAH DANA TERKUMPUL MANDIRI)  -->
    <!-- ======================================================== -->
    <div id="savingModal" class="fixed inset-0 z-50 hidden flex items-center justify-center p-4 bg-slate-900/60 backdrop-blur-xs">
        <div class="bg-white dark:bg-slate-900 rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-200 dark:border-slate-800 space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 dark:border-slate-800 pb-3">
                <div>
                    <h3 class="text-base font-extrabold text-slate-900 dark:text-white">Update Tabungan Wishlist</h3>
                    <p id="savingWishlistTitle" class="text-xs text-[#4ABDAC] font-bold mt-0.5 truncate"></p>
                </div>
                <button type="button" onclick="closeSavingModal()" class="text-slate-400 hover:text-slate-600 dark:hover:text-slate-300 font-bold text-lg">&times;</button>
            </div>

            <div class="p-3 rounded-xl bg-slate-50 dark:bg-slate-800/70 border border-slate-100 dark:border-slate-800 flex items-center justify-between text-xs">
                <div>
                    <span class="text-slate-400 block">Terkumpul saat ini</span>
                    <span id="savingCurrentText" class="font-extrabold text-slate-800 dark:text-white"></span>
                </div>
                <div class="text-right">
                    <span class="text-slate-400 block">Sisa kebutuhan</span>
                    <span id="savingRemainingText" class="font-extrabold text-[#4ABDAC]"></span>
                </div>
            </div>

            <form id="savingWishlistForm" method="POST" action="" class="space-y-4">
                @csrf
                @method('PATCH')

                <div>
                    <label for="tambah_dana_input" class="block text-xs font-bold text-slate-600 dark:text-slate-400 mb-1.5 uppercase tracking-wider">Tambah Nominal Tabungan (Rp)</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400 font-bold text-xs">Rp</span>
                        <input type="text" id="tambah_dana_input" inputmode="numeric" autocomplete="off" required placeholder="100.000"
                            data-rupiah-input data-rupiah-target="tambah_dana_value"
                            class="w-full pl-10 pr-3.5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 text-base font-extrabold text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-[#4ABDAC] transition">
                        <input type="hidden" id="tambah_dana_value" name="tambah_dana">
                    </div>

                    <!-- Quick Nominal Chips -->
                    <div class="flex flex-wrap items-center gap-1.5 mt-2.5">
                        <button type="button" onclick="setQuickSaving(50000)" class="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-slate-100 dark:bg-slate-800 hover:bg-[#4ABDAC]/15 hover:text-[#4ABDAC] text-slate-600 dark:text-slate-300 transition">+ 50rb</button>
                        <button type="button" onclick="setQuickSaving(100000)" class="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-slate-100 dark:bg-slate-800 hover:bg-[#4ABDAC]/15 hover:text-[#4ABDAC] text-slate-600 dark:text-slate-300 transition">+ 100rb</button>
                        <button type="button" onclick="setQuickSaving(250000)" class="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-slate-100 dark:bg-slate-800 hover:bg-[#4ABDAC]/15 hover:text-[#4ABDAC] text-slate-600 dark:text-slate-300 transition">+ 250rb</button>
                        <button type="button" onclick="setQuickSaving(500000)" class="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-slate-100 dark:bg-slate-800 hover:bg-[#4ABDAC]/15 hover:text-[#4ABDAC] text-slate-600 dark:text-slate-300 transition">+ 500rb</button>
                        <button type="button" onclick="setQuickSaving(1000000)" class="px-2.5 py-1 rounded-lg text-[11px] font-bold bg-slate-100 dark:bg-slate-800 hover:bg-[#4ABDAC]/15 hover:text-[#4ABDAC] text-slate-600 dark:text-slate-300 transition">+ 1jt</button>
                    </div>
                </div>

                <p class="text-[11px] text-slate-400 dark:text-slate-500">
                    Penambahan tabungan wishlist ini dicatat secara mandiri dan tidak memotong saldo transaksi utama Anda.
                </p>

                <div class="pt-1 flex items-center justify-end gap-2">
                    <button type="button" onclick="closeSavingModal()" class="px-4 py-2 rounded-xl text-xs font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition">Batal</button>
                    <button type="submit" class="px-5 py-2.5 bg-[#4ABDAC] hover:bg-[#3ca092] text-white text-xs font-bold rounded-xl shadow-md shadow-[#4ABDAC]/20 transition">Tambahkan Dana</button>
                </div>
            </form>
        </div>
    </div>

@endsection

@push('scripts')
<script>
    function formatRupiahDisplay(amount) {
        return 'Rp ' + Number(amount || 0).toLocaleString('id-ID');
    }

    function openCreateWishlistModal() {
        document.getElementById('createWishlistModal').classList.remove('hidden');
    }

    function closeCreateWishlistModal() {
        document.getElementById('createWishlistModal').classList.add('hidden');
    }

    function openEditWishlistModal(id, nama, kategori, target, terkumpul, tanggal) {
        const form = document.getElementById('editWishlistForm');
        form.action = `/wishlists/${id}`;

        document.getElementById('edit_nama_wishlist').value = nama;
        document.getElementById('edit_kategori').value = kategori;
        document.getElementById('edit_tanggal_target').value = tanggal;

        const targetInput = document.getElementById('edit_harga_target');
        targetInput.value = String(target);
        targetInput.dispatchEvent(new Event('input'));

        const savedInput = document.getElementById('edit_dana_terkumpul');
        savedInput.value = String(terkumpul);
        savedInput.dispatchEvent(new Event('input'));

        document.getElementById('editWishlistModal').classList.remove('hidden');
    }

    function closeEditWishlistModal() {
        document.getElementById('editWishlistModal').classList.add('hidden');
    }

    function openSavingModal(id, nama, target, terkumpul) {
        const form = document.getElementById('savingWishlistForm');
        form.action = `/wishlists/${id}/saving`;

        document.getElementById('savingWishlistTitle').innerText = nama;
        document.getElementById('savingCurrentText').innerText = formatRupiahDisplay(terkumpul);
        const remaining = Math.max(0, target - terkumpul);
        document.getElementById('savingRemainingText').innerText = formatRupiahDisplay(remaining);

        const amountInput = document.getElementById('tambah_dana_input');
        amountInput.value = '';
        amountInput.dispatchEvent(new Event('input'));

        document.getElementById('savingModal').classList.remove('hidden');
    }

    function closeSavingModal() {
        document.getElementById('savingModal').classList.add('hidden');
    }

    function setQuickSaving(amount) {
        const amountInput = document.getElementById('tambah_dana_input');
        amountInput.value = String(amount);
        amountInput.dispatchEvent(new Event('input'));
    }

    function confirmDeleteWishlist(button, wishlistName) {
        const isDark = document.documentElement.classList.contains('dark');
        Swal.fire({
            title: 'Hapus Wishlist?',
            text: `Wishlist "${wishlistName}" akan dihapus permanen beserta catatan progresnya.`,
            icon: 'warning',
            background: isDark ? '#0f172a' : '#ffffff',
            color: isDark ? '#f1f5f9' : '#1e293b',
            showCancelButton: true,
            confirmButtonColor: '#FC4A1A',
            cancelButtonColor: '#64748b',
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal',
            customClass: {
                popup: 'rounded-2xl border border-slate-200 dark:border-slate-800 shadow-2xl',
                confirmButton: 'rounded-xl font-bold px-5 py-2.5 text-xs',
                cancelButton: 'rounded-xl font-bold px-5 py-2.5 text-xs'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                button.closest('form').submit();
            }
        });
    }
</script>
@endpush

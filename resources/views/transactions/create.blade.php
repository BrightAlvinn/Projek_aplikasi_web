@extends('layouts.app')

@section('title', 'Catat Transaksi')
@section('page_title', 'Catat Transaksi Baru')

@section('content')

    <div class="max-w-2xl mx-auto">
        <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200 dark:border-slate-800 shadow-md p-6 sm:p-8 space-y-6 transition-colors">
            
            <div class="flex items-center justify-between pb-4 border-b border-slate-100 dark:border-slate-800">
                <div>
                    <h2 class="text-lg sm:text-xl font-bold text-slate-900 dark:text-white">Formulir Transaksi</h2>
                    <p class="text-xs text-slate-400 dark:text-slate-500 mt-0.5">Catat arus kas masuk atau keluar keuangan Anda</p>
                </div>
                <a href="{{ route('transactions.index') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    <span>Kembali</span>
                </a>
            </div>

            @if (isset($errors) && $errors->any())
                <div class="bg-rose-50 dark:bg-rose-950/40 border border-rose-100 dark:border-rose-900 text-rose-600 dark:text-rose-400 text-xs sm:text-sm p-3.5 rounded-xl">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('transactions.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                @csrf

                <!-- Jenis Transaksi -->
                <fieldset>
                    <legend class="block text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-2">Jenis Transaksi</legend>
                    <div class="grid grid-cols-2 gap-3">
                        <label class="relative cursor-pointer">
                            <input type="radio" name="type" value="income" class="peer sr-only" {{ old('type', request('type')) === 'income' ? 'checked' : '' }} required>
                            <span class="flex items-center justify-center gap-2 w-full px-4 py-3 border-2 border-slate-200 dark:border-slate-700 rounded-2xl text-sm font-bold text-slate-500 dark:text-slate-400 text-center transition hover:bg-teal-50/50 dark:hover:bg-teal-950/20 peer-checked:border-[#4ABDAC] peer-checked:bg-[#4ABDAC]/10 peer-checked:text-[#4ABDAC]">
                                <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                                <span>Pemasukan (+)</span>
                            </span>
                        </label>
                        <label class="relative cursor-pointer">
                            <input type="radio" name="type" value="expense" class="peer sr-only" {{ old('type', request('type', 'expense')) === 'expense' ? 'checked' : '' }} required>
                            <span class="flex items-center justify-center gap-2 w-full px-4 py-3 border-2 border-slate-200 dark:border-slate-700 rounded-2xl text-sm font-bold text-slate-500 dark:text-slate-400 text-center transition hover:bg-rose-50/50 dark:hover:bg-rose-950/20 peer-checked:border-rose-500 peer-checked:bg-rose-50/20 dark:peer-checked:bg-rose-950/40 peer-checked:text-rose-600 dark:peer-checked:text-rose-400">
                                <span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span>
                                <span>Pengeluaran (-)</span>
                            </span>
                        </label>
                    </div>
                </fieldset>

                <!-- Scan Nota / Upload Foto Struk Otomatis (OCR) -->
                <div class="rounded-2xl border-2 border-dashed border-slate-200 dark:border-slate-700 bg-slate-50/70 dark:bg-slate-800/40 p-4 space-y-3 transition-colors" id="receiptDropzone">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="flex items-start gap-3">
                            <div class="w-10 h-10 rounded-xl bg-[#4ABDAC]/15 text-[#4ABDAC] flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </div>
                            <div>
                                <div class="flex items-center gap-2 flex-wrap">
                                    <span class="text-xs sm:text-sm font-extrabold text-slate-800 dark:text-slate-100">Scan Nota / Upload Foto Struk</span>
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-[#4ABDAC]/15 text-[#2e7e73] dark:text-[#4ABDAC]">Auto-Fill OCR</span>
                                </div>
                                <p class="text-[11px] text-slate-500 dark:text-slate-400 mt-0.5">
                                    Ambil foto nota atau upload struk untuk mengisi nominal, tanggal, dan deskripsi secara otomatis.
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center gap-2 shrink-0">
                            <!-- Input Kamera Langsung (capture="environment") -->
                            <input type="file" id="receiptCameraInput" accept="image/*" capture="environment" class="sr-only">
                            <!-- Input File Galeri / Upload (sekaligus dikirim ke server bila disimpan) -->
                            <input type="file" id="receiptFileInput" name="receipt" accept="image/*" class="sr-only">

                            <label for="receiptCameraInput" class="cursor-pointer inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-[#4ABDAC] hover:bg-[#3ca092] text-white text-xs font-bold shadow-xs transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                <span>Scan Nota</span>
                            </label>

                            <label for="receiptFileInput" class="cursor-pointer inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 hover:bg-slate-100 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 text-xs font-bold shadow-2xs transition">
                                <svg class="w-4 h-4 text-[#4ABDAC]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <span>Pilih Foto</span>
                            </label>
                        </div>
                    </div>

                    <!-- Preview Gambar Struk & Indikator Loading OCR -->
                    <div id="receiptPreviewWrapper" class="hidden pt-3 border-t border-slate-200/80 dark:border-slate-700/80 space-y-3">
                        <div class="flex flex-col sm:flex-row gap-4 items-start">
                            <div class="relative w-24 h-28 rounded-xl overflow-hidden border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 shrink-0 shadow-2xs">
                                <img id="receiptPreviewImage" src="" alt="Preview Foto Struk" class="w-full h-full object-cover">
                            </div>

                            <div class="flex-1 min-w-0 w-full space-y-2">
                                <div class="flex items-center justify-between gap-2">
                                    <p id="receiptFileName" class="text-xs font-bold text-slate-700 dark:text-slate-200 truncate"></p>
                                    <div class="flex items-center gap-1.5 shrink-0">
                                        <button type="button" id="rescanReceiptBtn" class="px-2.5 py-1 rounded-lg text-[11px] font-bold text-[#4ABDAC] hover:bg-[#4ABDAC]/10 transition">Scan Ulang</button>
                                        <button type="button" id="clearReceiptBtn" class="px-2.5 py-1 rounded-lg text-[11px] font-bold text-rose-600 dark:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/40 transition">Hapus</button>
                                    </div>
                                </div>

                                <!-- Loading Status Indicator -->
                                <div id="ocrLoadingBox" class="hidden space-y-1.5">
                                    <div class="flex items-center justify-between text-[11px]">
                                        <span class="inline-flex items-center gap-1.5 font-bold text-[#4ABDAC]">
                                            <svg class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24">
                                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                                            </svg>
                                            <span id="ocrStatusText">Memproses gambar struk...</span>
                                        </span>
                                        <span id="ocrProgressPercent" class="font-mono font-bold text-slate-500 dark:text-slate-400">0%</span>
                                    </div>
                                    <div class="w-full h-1.5 bg-slate-200 dark:bg-slate-700 rounded-full overflow-hidden">
                                        <div id="ocrProgressBar" class="h-full bg-[#4ABDAC] rounded-full transition-all duration-200" style="width: 0%"></div>
                                    </div>
                                </div>

                                <!-- OCR Result Summary -->
                                <div id="ocrResultBox" class="hidden rounded-xl p-2.5 text-[11px] space-y-1.5">
                                    <p id="ocrResultBanner" class="font-bold"></p>
                                    <div id="ocrExtractedChips" class="flex flex-wrap gap-1.5"></div>
                                    <details class="text-[10px] text-slate-500 dark:text-slate-400">
                                        <summary class="cursor-pointer font-semibold hover:text-slate-700 dark:hover:text-slate-200">Lihat teks mentah hasil OCR</summary>
                                        <pre id="ocrRawTextPreview" class="mt-1.5 p-2 rounded-lg bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 max-h-28 overflow-y-auto whitespace-pre-wrap font-mono text-[10px]"></pre>
                                    </details>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Nominal -->
                <div>
                    <label for="amount" class="block text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1.5">Nominal (Rp)</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 font-bold text-base">Rp</span>
                        <input type="text" id="amount" inputmode="numeric" autocomplete="off" value="{{ old('amount') }}" placeholder="50.000" required
                            data-rupiah-input data-rupiah-target="amount_value"
                            class="block w-full pl-12 pr-4 py-3 border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 rounded-xl text-lg sm:text-xl font-bold text-slate-900 dark:text-white placeholder:text-slate-300 dark:placeholder:text-slate-600 focus:outline-none focus:ring-2 focus:ring-[#4ABDAC] transition">
                        <input type="hidden" id="amount_value" name="amount" value="{{ old('amount') }}">
                    </div>
                </div>

                <!-- Kategori & Tanggal -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="category_id" class="block text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1.5">Kategori</label>
                        <select id="category_id" name="category_id" required
                            class="block w-full px-4 py-3 border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 rounded-xl text-sm font-semibold text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-[#4ABDAC] transition">
                            <option value="">Pilih Kategori</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }} ({{ $cat->type === 'income' ? 'Masuk' : 'Keluar' }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label for="transaction_date" class="block text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1.5">Tanggal</label>
                        <input type="date" id="transaction_date" name="transaction_date" value="{{ old('transaction_date', date('Y-m-d')) }}" required
                            class="block w-full px-4 py-3 border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 rounded-xl text-sm font-semibold text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-[#4ABDAC] transition">
                    </div>
                </div>

                <!-- Deskripsi -->
                <div>
                    <label for="description" class="block text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1.5">Deskripsi Singkat</label>
                    <input type="text" id="description" name="description" value="{{ old('description') }}" placeholder="Misal: Makan Siang, Bensin, Gaji Bulanan..." required
                        class="block w-full px-4 py-3 border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 rounded-xl text-sm font-medium text-slate-900 dark:text-white placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#4ABDAC] transition">
                </div>

                <!-- Catatan Tambahan (Opsional) -->
                <div>
                    <label for="notes" class="block text-xs font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 mb-1.5">Catatan Tambahan (Opsional)</label>
                    <textarea id="notes" name="notes" rows="2" placeholder="Keterangan atau rincian opsional..."
                        class="block w-full px-4 py-3 border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-800 rounded-xl text-sm font-medium text-slate-900 dark:text-white placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-[#4ABDAC] transition">{{ old('notes') }}</textarea>
                </div>

                <!-- Tombol Submit -->
                <div class="pt-2 flex items-center justify-end gap-3">
                    <a href="{{ route('transactions.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 text-xs sm:text-sm font-bold hover:bg-slate-50 dark:hover:bg-slate-800 transition">
                        Batal
                    </a>
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#4ABDAC] hover:bg-[#3ca092] text-white text-xs sm:text-sm font-bold shadow-md shadow-[#4ABDAC]/20 transition flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        <span>Simpan Transaksi</span>
                    </button>
                </div>
            </form>

        </div>
    </div>

@endsection

@push('scripts')
<!-- Tesseract.js Client-Side OCR Engine (CDN) -->
<script src="https://cdn.jsdelivr.net/npm/tesseract.js@5/dist/tesseract.min.js"></script>

<script>
    (function () {
        const cameraInput = document.getElementById('receiptCameraInput');
        const fileInput = document.getElementById('receiptFileInput');
        const dropzone = document.getElementById('receiptDropzone');
        const previewWrapper = document.getElementById('receiptPreviewWrapper');
        const previewImage = document.getElementById('receiptPreviewImage');
        const fileNameLabel = document.getElementById('receiptFileName');
        const rescanBtn = document.getElementById('rescanReceiptBtn');
        const clearBtn = document.getElementById('clearReceiptBtn');

        const loadingBox = document.getElementById('ocrLoadingBox');
        const statusText = document.getElementById('ocrStatusText');
        const progressPercent = document.getElementById('ocrProgressPercent');
        const progressBar = document.getElementById('ocrProgressBar');

        const resultBox = document.getElementById('ocrResultBox');
        const resultBanner = document.getElementById('ocrResultBanner');
        const extractedChips = document.getElementById('ocrExtractedChips');
        const rawTextPreview = document.getElementById('ocrRawTextPreview');

        const amountInput = document.getElementById('amount');
        const dateInput = document.getElementById('transaction_date');
        const descriptionInput = document.getElementById('description');

        let currentReceiptFile = null;
        let currentObjectUrl = null;

        function getSelectedType() {
            const checked = document.querySelector('input[name="type"]:checked');
            return checked ? checked.value : 'expense';
        }

        function syncFileToFormInput(file) {
            if (!fileInput || !file) return;
            try {
                const dt = new DataTransfer();
                dt.items.add(file);
                fileInput.files = dt.files;
            } catch (e) {
                // Fallback jika browser membatasi DataTransfer assignment
            }
        }

        function handleFileSelection(file, fromCamera = false) {
            if (!file || !file.type.startsWith('image/')) {
                return;
            }

            currentReceiptFile = file;
            if (fromCamera) {
                syncFileToFormInput(file);
            }

            if (currentObjectUrl) {
                URL.revokeObjectURL(currentObjectUrl);
            }
            currentObjectUrl = URL.createObjectURL(file);

            previewImage.src = currentObjectUrl;
            fileNameLabel.textContent = file.name || 'foto_struk.jpg';
            previewWrapper.classList.remove('hidden');

            runOcrScan(file);
        }

        function resetReceiptScanner() {
            currentReceiptFile = null;
            if (currentObjectUrl) {
                URL.revokeObjectURL(currentObjectUrl);
                currentObjectUrl = null;
            }
            if (cameraInput) cameraInput.value = '';
            if (fileInput) fileInput.value = '';
            previewImage.src = '';
            previewWrapper.classList.add('hidden');
            loadingBox.classList.add('hidden');
            resultBox.classList.add('hidden');
            rawTextPreview.textContent = '';
        }

        /**
         * Konversi token angka struk (mis. "125.000", "125,000.00", "Rp 45.500") menjadi integer Rupiah valid.
         */
        function parseRupiahToken(token) {
            if (!token) return null;
            let cleaned = token.trim();
            const hasCurrencyOrSep = /(?:rp|idr|[.,\s])/i.test(cleaned);

            // Hapus awalan Rp / IDR dan spasi
            cleaned = cleaned.replace(/^(?:rp|idr)\.?\s*/i, '').trim();

            // Hapus bagian sen di belakang seperti ,00 atau .00
            cleaned = cleaned.replace(/[.,]00$/, '');

            // Ambil hanya digit
            const digitsOnly = cleaned.replace(/[^\d]/g, '');
            if (!digitsOnly) return null;

            // Abaikan nomor telepon / nomor resi panjang tanpa pemisah ribuan/Rp
            if (!hasCurrencyOrSep && digitsOnly.length > 8) {
                return null;
            }

            const value = parseInt(digitsOnly, 10);
            if (Number.isNaN(value) || value < 100 || value > 500000000) {
                return null;
            }

            return value;
        }

        /**
         * Ekstrak nominal total belanja terbesar yang valid dari baris kata kunci total.
         */
        function extractTotalAmount(lines) {
            const primaryKeywordRegex = /\b(GRAND\s*TOTAL|TOTAL\s*BAYAR|TOTAL\s*BELANJA|TOTAL\s*TAGIHAN|TOTAL|JUMLAH\s*BAYAR|JUMLAH)\b/i;
            const secondaryKeywordRegex = /\b(TUNAI|BAYAR)\b/i;
            const excludeLineRegex = /\b(KEMBALI|KEMBALIAN|CHANGE|QTY|ITEM|POIN|POINT|DISKON|HEMAT)\b/i;
            const moneyRegex = /(?:(?:rp|idr)\.?\s*)?\d{1,3}(?:[.,\s]\d{3})+(?:[.,]00)?|(?:(?:rp|idr)\.?\s*)\d{3,9}(?:[.,]00)?|\b\d{4,8}\b/gi;

            const collectAmounts = (regex) => {
                const candidates = [];
                for (const line of lines) {
                    if (!regex.test(line) || excludeLineRegex.test(line)) {
                        continue;
                    }
                    const matches = line.match(moneyRegex) || [];
                    for (const match of matches) {
                        const parsed = parseRupiahToken(match);
                        if (parsed !== null) {
                            candidates.push(parsed);
                        }
                    }
                }
                return candidates;
            };

            const primaryCandidates = collectAmounts(primaryKeywordRegex);
            if (primaryCandidates.length > 0) {
                return Math.max(...primaryCandidates);
            }

            const secondaryCandidates = collectAmounts(secondaryKeywordRegex);
            if (secondaryCandidates.length > 0) {
                return Math.max(...secondaryCandidates);
            }

            // Fallback: cari nominal berformat mata uang (dengan Rp atau pemisah ribuan) di seluruh struk
            const fallbackRegex = /(?:(?:rp|idr)\.?\s*)\d{1,3}(?:[.,]\d{3})*(?:[.,]00)?|\b\d{1,3}(?:[.,]\d{3})+(?:[.,]00)?\b/gi;
            const fallbackCandidates = [];

            for (const line of lines) {
                if (excludeLineRegex.test(line)) continue;
                const matches = line.match(fallbackRegex) || [];
                for (const match of matches) {
                    const parsed = parseRupiahToken(match);
                    if (parsed !== null) {
                        fallbackCandidates.push(parsed);
                    }
                }
            }

            return fallbackCandidates.length > 0 ? Math.max(...fallbackCandidates) : null;
        }

        /**
         * Ekstrak tanggal transaksi dan konversi ke format YYYY-MM-DD.
         */
        function extractDate(text) {
            const pad = (n) => String(n).padStart(2, '0');
            const isValidDateParts = (year, month, day) => {
                if (year < 2000 || year > 2099 || month < 1 || month > 12 || day < 1 || day > 31) {
                    return false;
                }
                const d = new Date(year, month - 1, day);
                return d.getFullYear() === year && d.getMonth() === month - 1 && d.getDate() === day;
            };

            // 1. YYYY-MM-DD atau YYYY/MM/DD
            let m = text.match(/\b(20\d{2})[-/.](\d{1,2})[-/.](\d{1,2})\b/);
            if (m) {
                const year = parseInt(m[1], 10);
                const month = parseInt(m[2], 10);
                const day = parseInt(m[3], 10);
                if (isValidDateParts(year, month, day)) {
                    return `${year}-${pad(month)}-${pad(day)}`;
                }
            }

            // 2. DD/MM/YYYY atau DD-MM-YYYY atau DD.MM.YYYY
            m = text.match(/\b(\d{1,2})[-/.](\d{1,2})[-/.](20\d{2})\b/);
            if (m) {
                const day = parseInt(m[1], 10);
                const month = parseInt(m[2], 10);
                const year = parseInt(m[3], 10);
                if (isValidDateParts(year, month, day)) {
                    return `${year}-${pad(month)}-${pad(day)}`;
                }
            }

            // 3. DD/MM/YY atau DD-MM-YY
            m = text.match(/\b(\d{1,2})[-/.](\d{1,2})[-/.](\d{2})\b/);
            if (m) {
                const day = parseInt(m[1], 10);
                const month = parseInt(m[2], 10);
                const year = 2000 + parseInt(m[3], 10);
                if (isValidDateParts(year, month, day)) {
                    return `${year}-${pad(month)}-${pad(day)}`;
                }
            }

            // 4. Pola nama bulan Indonesia / Inggris (mis. 01 Des 2026)
            const monthMap = {
                jan: 1, januari: 1, january: 1,
                feb: 2, februari: 2, february: 2,
                mar: 3, maret: 3, march: 3,
                apr: 4, april: 4,
                mei: 5, may: 5,
                jun: 6, juni: 6, june: 6,
                jul: 7, juli: 7, july: 7,
                agu: 8, ags: 8, agustus: 8, aug: 8, august: 8,
                sep: 9, sept: 9, september: 9,
                okt: 10, oktober: 10, oct: 10, october: 10,
                nov: 11, november: 11,
                des: 12, desember: 12, dec: 12, december: 12,
            };

            m = text.match(/\b(\d{1,2})\s+([A-Za-z]{3,10})\s+(20\d{2}|\d{2})\b/i);
            if (m) {
                const day = parseInt(m[1], 10);
                const month = monthMap[m[2].toLowerCase()] || 0;
                const yearRaw = parseInt(m[3], 10);
                const year = yearRaw < 100 ? 2000 + yearRaw : yearRaw;
                if (isValidDateParts(year, month, day)) {
                    return `${year}-${pad(month)}-${pad(day)}`;
                }
            }

            return null;
        }

        /**
         * Ekstrak nama toko/merchant dari baris atas struk untuk dijadikan deskripsi transaksi.
         */
        function extractMerchantDescription(lines) {
            const noiseRegex = /^(?:struk|nota|receipt|invoice|npwp|telp|tel|hp|wa|jl|jalan|no|tgl|tanggal|kasir|operator|terima\s*kasih|thank\s*you|selamat\s*datang)\b/i;
            const dateOrTimeRegex = /^\d{1,2}[-/.]\d{1,2}[-/.]\d{2,4}/;

            for (const rawLine of lines.slice(0, 7)) {
                const cleaned = rawLine
                    .replace(/[^A-Za-z0-9\s&.,'-]/g, ' ')
                    .replace(/\s+/g, ' ')
                    .trim();

                if (cleaned.length < 3) continue;
                if (/^[\d\s.,-]+$/.test(cleaned)) continue;
                if (noiseRegex.test(cleaned)) continue;
                if (dateOrTimeRegex.test(cleaned)) continue;

                // Format huruf agar rapi (Title Case jika seluruhnya huruf besar)
                const formattedMerchant = cleaned === cleaned.toUpperCase()
                    ? cleaned.toLowerCase().replace(/\b\w/g, (c) => c.toUpperCase())
                    : cleaned;

                return getSelectedType() === 'income'
                    ? `Penerimaan - ${formattedMerchant}`
                    : `Belanja di ${formattedMerchant}`;
            }

            return null;
        }

        function parseReceiptText(rawText) {
            const lines = (rawText || '')
                .split(/\r?\n/)
                .map((l) => l.trim())
                .filter((l) => l.length > 0);

            return {
                amount: extractTotalAmount(lines),
                date: extractDate(rawText || ''),
                description: extractMerchantDescription(lines),
            };
        }

        async function runOcrScan(file) {
            if (typeof Tesseract === 'undefined') {
                resultBox.classList.remove('hidden');
                resultBox.className = 'rounded-xl p-2.5 text-[11px] space-y-1.5 bg-rose-50 dark:bg-rose-950/40 text-rose-700 dark:text-rose-300 border border-rose-200 dark:border-rose-800';
                resultBanner.textContent = 'Library OCR (Tesseract.js) gagal dimuat. Periksa koneksi internet Anda.';
                return;
            }

            loadingBox.classList.remove('hidden');
            resultBox.classList.add('hidden');
            statusText.textContent = 'Memuat engine OCR...';
            progressPercent.textContent = '0%';
            progressBar.style.width = '0%';

            try {
                const { data } = await Tesseract.recognize(file, 'eng', {
                    logger: (info) => {
                        if (info.status === 'recognizing text') {
                            const pct = Math.round((info.progress || 0) * 100);
                            statusText.textContent = 'Membaca teks pada struk...';
                            progressPercent.textContent = `${pct}%`;
                            progressBar.style.width = `${pct}%`;
                        } else if (info.status) {
                            statusText.textContent = 'Menyiapkan pemindai...';
                        }
                    },
                });

                const rawText = (data && data.text) ? data.text.trim() : '';
                const parsed = parseReceiptText(rawText);

                rawTextPreview.textContent = rawText || '(Tidak ada teks yang terbaca)';

                const filledItems = [];

                if (parsed.amount !== null && amountInput) {
                    amountInput.value = String(parsed.amount);
                    amountInput.dispatchEvent(new Event('input', { bubbles: true }));
                    filledItems.push(`Nominal: Rp ${parsed.amount.toLocaleString('id-ID')}`);
                }

                if (parsed.date && dateInput) {
                    dateInput.value = parsed.date;
                    filledItems.push(`Tanggal: ${parsed.date}`);
                }

                if (parsed.description && descriptionInput) {
                    descriptionInput.value = parsed.description;
                    filledItems.push(`Deskripsi: ${parsed.description}`);
                }

                loadingBox.classList.add('hidden');
                resultBox.classList.remove('hidden');

                if (filledItems.length > 0) {
                    resultBox.className = 'rounded-xl p-2.5 text-[11px] space-y-1.5 bg-emerald-50 dark:bg-emerald-950/40 text-emerald-700 dark:text-emerald-300 border border-emerald-200 dark:border-emerald-800';
                    resultBanner.textContent = 'Data struk berhasil diisi otomatis! Silakan periksa kembali sebelum menyimpan.';
                    extractedChips.replaceChildren(
                        ...filledItems.map((item) => {
                            const span = document.createElement('span');
                            span.className = 'px-2 py-0.5 rounded-md bg-white/80 dark:bg-slate-900/80 border border-emerald-200 dark:border-emerald-800 font-semibold';
                            span.textContent = item;
                            return span;
                        })
                    );
                } else {
                    resultBox.className = 'rounded-xl p-2.5 text-[11px] space-y-1.5 bg-amber-50 dark:bg-amber-950/40 text-amber-700 dark:text-amber-300 border border-amber-200 dark:border-amber-800';
                    resultBanner.textContent = 'Gambar terbaca, namun nominal/tanggal tidak terdeteksi otomatis. Silakan isi manual.';
                    extractedChips.innerHTML = '';
                }
            } catch (error) {
                loadingBox.classList.add('hidden');
                resultBox.classList.remove('hidden');
                resultBox.className = 'rounded-xl p-2.5 text-[11px] space-y-1.5 bg-rose-50 dark:bg-rose-950/40 text-rose-700 dark:text-rose-300 border border-rose-200 dark:border-rose-800';
                resultBanner.textContent = 'Gagal memindai struk. Pastikan gambar jelas atau isi form secara manual.';
                extractedChips.innerHTML = '';
            }
        }

        if (cameraInput) {
            cameraInput.addEventListener('change', (e) => {
                const file = e.target.files && e.target.files[0];
                if (file) handleFileSelection(file, true);
            });
        }

        if (fileInput) {
            fileInput.addEventListener('change', (e) => {
                const file = e.target.files && e.target.files[0];
                if (file) handleFileSelection(file, false);
            });
        }

        if (rescanBtn) {
            rescanBtn.addEventListener('click', () => {
                if (currentReceiptFile) {
                    runOcrScan(currentReceiptFile);
                }
            });
        }

        if (clearBtn) {
            clearBtn.addEventListener('click', resetReceiptScanner);
        }

        if (dropzone) {
            dropzone.addEventListener('dragover', (e) => {
                e.preventDefault();
                dropzone.classList.add('border-[#4ABDAC]', 'bg-[#4ABDAC]/5');
            });
            dropzone.addEventListener('dragleave', () => {
                dropzone.classList.remove('border-[#4ABDAC]', 'bg-[#4ABDAC]/5');
            });
            dropzone.addEventListener('drop', (e) => {
                e.preventDefault();
                dropzone.classList.remove('border-[#4ABDAC]', 'bg-[#4ABDAC]/5');
                const file = e.dataTransfer && e.dataTransfer.files && e.dataTransfer.files[0];
                if (file) {
                    syncFileToFormInput(file);
                    handleFileSelection(file, false);
                }
            });
        }

        // Ekspos parser agar dapat diverifikasi juga secara terprogram
        window.CatatuangReceiptParser = { parseReceiptText };
    })();
</script>
@endpush

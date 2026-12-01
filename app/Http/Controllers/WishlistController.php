<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Wishlist;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class WishlistController extends Controller
{
    /**
     * Tampilkan halaman perencanaan Wishlist & target impian pengguna.
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $avgMonthlyNet = $this->calculateAverageMonthlyNet($user);

        // Ambil seluruh wishlist milik user untuk ringkasan header KPI
        $allWishlists = $user->wishlists()->get();

        $activeWishlists = $allWishlists->where('status', Wishlist::STATUS_BERJALAN);
        $achievedWishlists = $allWishlists->where('status', Wishlist::STATUS_TERCAPAI);

        $totalActiveTarget = (float) $activeWishlists->sum('harga_target');
        $totalActiveSaved = (float) $activeWishlists->sum('dana_terkumpul');
        $totalActiveRemaining = (float) $activeWishlists->sum(function (Wishlist $item) {
            return max(0.0, (float) $item->harga_target - (float) $item->dana_terkumpul);
        });
        $totalSavedAll = (float) $allWishlists->sum('dana_terkumpul');

        // Query terfilter untuk Grid Card
        $query = $user->wishlists();

        $selectedCategory = $request->query('kategori', '');
        if ($selectedCategory !== '' && in_array($selectedCategory, Wishlist::CATEGORIES, true)) {
            $query->where('kategori', $selectedCategory);
        } else {
            $selectedCategory = '';
        }

        $selectedStatus = $request->query('status', '');
        if (in_array($selectedStatus, [Wishlist::STATUS_BERJALAN, Wishlist::STATUS_TERCAPAI], true)) {
            $query->where('status', $selectedStatus);
        } else {
            $selectedStatus = '';
        }

        $wishlists = $query
            ->orderByRaw("CASE WHEN status = 'berjalan' THEN 0 ELSE 1 END")
            ->orderBy('tanggal_target')
            ->latest('id')
            ->get()
            ->map(function (Wishlist $wishlist) use ($avgMonthlyNet) {
                $wishlist->setAttribute('projection', $wishlist->calculateProjection($avgMonthlyNet));

                return $wishlist;
            });

        // Hitung jumlah wishlist per kategori (untuk badge filter)
        $categoryCounts = $allWishlists->groupBy('kategori')->map->count();

        return view('wishlists.index', [
            'wishlists' => $wishlists,
            'categories' => Wishlist::CATEGORIES,
            'selectedCategory' => $selectedCategory,
            'selectedStatus' => $selectedStatus,
            'categoryCounts' => $categoryCounts,
            'totalWishlistsCount' => $allWishlists->count(),
            'activeCount' => $activeWishlists->count(),
            'achievedCount' => $achievedWishlists->count(),
            'totalActiveTarget' => $totalActiveTarget,
            'totalActiveSaved' => $totalActiveSaved,
            'totalActiveRemaining' => $totalActiveRemaining,
            'totalSavedAll' => $totalSavedAll,
            'avgMonthlyNet' => $avgMonthlyNet,
        ]);
    }

    /**
     * Simpan wishlist baru milik pengguna yang login.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_wishlist' => ['required', 'string', 'max:150'],
            'kategori' => ['required', 'string', Rule::in(Wishlist::CATEGORIES)],
            'harga_target' => ['required', 'numeric', 'min:1'],
            'dana_terkumpul' => ['nullable', 'numeric', 'min:0'],
            'tanggal_target' => ['required', 'date'],
        ], [
            'nama_wishlist.required' => 'Nama wishlist wajib diisi.',
            'kategori.required' => 'Kategori wishlist wajib dipilih.',
            'harga_target.required' => 'Harga target wajib diisi.',
            'harga_target.min' => 'Harga target minimal Rp 1.',
            'tanggal_target.required' => 'Tanggal target wajib ditentukan.',
        ]);

        $danaTerkumpul = (float) ($validated['dana_terkumpul'] ?? 0);
        $hargaTarget = (float) $validated['harga_target'];
        $status = $danaTerkumpul >= $hargaTarget
            ? Wishlist::STATUS_TERCAPAI
            : Wishlist::STATUS_BERJALAN;

        $request->user()->wishlists()->create([
            'nama_wishlist' => $validated['nama_wishlist'],
            'kategori' => $validated['kategori'],
            'harga_target' => $hargaTarget,
            'dana_terkumpul' => $danaTerkumpul,
            'tanggal_target' => $validated['tanggal_target'],
            'status' => $status,
        ]);

        return redirect()->route('wishlists.index')
            ->with('success', 'Wishlist "' . $validated['nama_wishlist'] . '" berhasil ditambahkan!');
    }

    /**
     * Perbarui data wishlist milik pengguna yang login.
     */
    public function update(Request $request, Wishlist $wishlist): RedirectResponse
    {
        $this->ensureOwnedByUser($request, $wishlist);

        $validated = $request->validate([
            'nama_wishlist' => ['required', 'string', 'max:150'],
            'kategori' => ['required', 'string', Rule::in(Wishlist::CATEGORIES)],
            'harga_target' => ['required', 'numeric', 'min:1'],
            'dana_terkumpul' => ['nullable', 'numeric', 'min:0'],
            'tanggal_target' => ['required', 'date'],
        ]);

        $danaTerkumpul = (float) ($validated['dana_terkumpul'] ?? 0);
        $hargaTarget = (float) $validated['harga_target'];
        $status = $danaTerkumpul >= $hargaTarget
            ? Wishlist::STATUS_TERCAPAI
            : Wishlist::STATUS_BERJALAN;

        $wishlist->update([
            'nama_wishlist' => $validated['nama_wishlist'],
            'kategori' => $validated['kategori'],
            'harga_target' => $hargaTarget,
            'dana_terkumpul' => $danaTerkumpul,
            'tanggal_target' => $validated['tanggal_target'],
            'status' => $status,
        ]);

        return redirect()->route('wishlists.index')
            ->with('success', 'Wishlist "' . $wishlist->nama_wishlist . '" berhasil diperbarui!');
    }

    /**
     * Tambah nominal dana terkumpul wishlist secara mandiri (tanpa memotong saldo transaksi utama).
     */
    public function addSaving(Request $request, Wishlist $wishlist): RedirectResponse
    {
        $this->ensureOwnedByUser($request, $wishlist);

        $validated = $request->validate([
            'tambah_dana' => ['required', 'numeric', 'min:1'],
        ], [
            'tambah_dana.required' => 'Nominal tabungan wajib diisi.',
            'tambah_dana.min' => 'Nominal tabungan minimal Rp 1.',
        ]);

        $addedAmount = (float) $validated['tambah_dana'];
        $newDanaTerkumpul = (float) $wishlist->dana_terkumpul + $addedAmount;
        $isAchieved = $newDanaTerkumpul >= (float) $wishlist->harga_target;

        $wishlist->update([
            'dana_terkumpul' => $newDanaTerkumpul,
            'status' => $isAchieved ? Wishlist::STATUS_TERCAPAI : Wishlist::STATUS_BERJALAN,
        ]);

        $formattedAdded = 'Rp ' . number_format($addedAmount, 0, ',', '.');
        $message = $isAchieved
            ? "Tabungan {$formattedAdded} ditambahkan! Selamat, target \"{$wishlist->nama_wishlist}\" telah TERCAPAI!"
            : "Tabungan sebesar {$formattedAdded} berhasil ditambahkan ke \"{$wishlist->nama_wishlist}\".";

        return redirect()->route('wishlists.index')->with('success', $message);
    }

    /**
     * Hapus wishlist milik pengguna yang login.
     */
    public function destroy(Request $request, Wishlist $wishlist): RedirectResponse
    {
        $this->ensureOwnedByUser($request, $wishlist);

        $name = $wishlist->nama_wishlist;
        $wishlist->delete();

        return redirect()->route('wishlists.index')
            ->with('success', "Wishlist \"{$name}\" berhasil dihapus.");
    }

    /**
     * Hitung rata-rata surplus / arus kas net bulanan user dalam 3 bulan terakhir.
     */
    private function calculateAverageMonthlyNet(User $user): float
    {
        $now = Carbon::now();
        $monthlyNets = [];

        for ($i = 0; $i < 3; $i++) {
            $date = $now->copy()->subMonths($i);
            $start = $date->copy()->startOfMonth()->toDateString();
            $end = $date->copy()->endOfMonth()->toDateString();

            $income = (float) $user->transactions()->income()
                ->whereBetween('transaction_date', [$start, $end])
                ->sum('amount');

            $expense = (float) $user->transactions()->expense()
                ->whereBetween('transaction_date', [$start, $end])
                ->sum('amount');

            if ($income > 0 || $expense > 0) {
                $monthlyNets[] = $income - $expense;
            }
        }

        if (count($monthlyNets) === 0) {
            return 0.0;
        }

        return round(array_sum($monthlyNets) / count($monthlyNets), 2);
    }

    /**
     * Pastikan wishlist benar-benar milik pengguna yang login.
     */
    private function ensureOwnedByUser(Request $request, Wishlist $wishlist): void
    {
        abort_unless($wishlist->user_id === $request->user()->id, 404);
    }
}

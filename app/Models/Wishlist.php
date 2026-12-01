<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Wishlist extends Model
{
    use HasFactory;

    public const CATEGORIES = [
        'Liburan',
        'Barang & Gadget',
        'Kendaraan',
        'Pendidikan',
        'Dana Darurat',
        'Lainnya',
    ];

    public const STATUS_BERJALAN = 'berjalan';
    public const STATUS_TERCAPAI = 'tercapai';

    protected $fillable = [
        'user_id',
        'nama_wishlist',
        'kategori',
        'harga_target',
        'dana_terkumpul',
        'tanggal_target',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'harga_target' => 'decimal:2',
            'dana_terkumpul' => 'decimal:2',
            'tanggal_target' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeBerjalan(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_BERJALAN);
    }

    public function scopeTercapai(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_TERCAPAI);
    }

    /**
     * Hitung sisa dana, sisa waktu, rekomendasi sisihan, serta insight kemampuan menabung.
     *
     * @return array{
     *     sisa_dana: float,
     *     persentase: float,
     *     sisa_hari: int,
     *     sisa_minggu: int,
     *     sisa_bulan: int,
     *     is_overdue: bool,
     *     is_due_today: bool,
     *     rekomendasi_harian: float,
     *     rekomendasi_mingguan: float,
     *     rekomendasi_bulanan: float,
     *     insight_level: string,
     *     insight_label: string,
     *     insight_message: string,
     *     persen_surplus: ?float,
     * }
     */
    public function calculateProjection(float $avgMonthlyNet = 0.0): array
    {
        $hargaTarget = (float) $this->harga_target;
        $danaTerkumpul = (float) $this->dana_terkumpul;
        $sisaDana = max(0.0, $hargaTarget - $danaTerkumpul);
        $persentase = $hargaTarget > 0
            ? min(100.0, round(($danaTerkumpul / $hargaTarget) * 100, 1))
            : 0.0;

        $today = Carbon::today();
        $targetDate = $this->tanggal_target
            ? $this->tanggal_target->copy()->startOfDay()
            : $today->copy();

        $isOverdue = $targetDate->lessThan($today);
        $isDueToday = $targetDate->equalTo($today);
        $isAchieved = $this->status === self::STATUS_TERCAPAI || $sisaDana <= 0;

        if ($isAchieved) {
            return [
                'sisa_dana' => 0.0,
                'persentase' => 100.0,
                'sisa_hari' => $targetDate->greaterThan($today) ? (int) $today->diffInDays($targetDate) : 0,
                'sisa_minggu' => $targetDate->greaterThan($today) ? max(1, (int) ceil($today->diffInDays($targetDate) / 7)) : 0,
                'sisa_bulan' => $targetDate->greaterThan($today) ? max(1, (int) ceil($today->diffInDays($targetDate) / 30)) : 0,
                'is_overdue' => false,
                'is_due_today' => false,
                'rekomendasi_harian' => 0.0,
                'rekomendasi_mingguan' => 0.0,
                'rekomendasi_bulanan' => 0.0,
                'insight_level' => 'tercapai',
                'insight_label' => 'Target Tercapai',
                'insight_message' => 'Selamat! Dana untuk target impian ini sudah terpenuhi.',
                'persen_surplus' => 0.0,
            ];
        }

        if ($targetDate->greaterThan($today)) {
            $sisaHari = max(1, (int) $today->diffInDays($targetDate));
            $sisaMinggu = max(1, (int) ceil($sisaHari / 7));
            $sisaBulan = max(1, (int) ceil($sisaHari / 30));

            $rekomendasiHarian = ceil($sisaDana / $sisaHari);
            $rekomendasiMingguan = ceil($sisaDana / $sisaMinggu);
            $rekomendasiBulanan = ceil($sisaDana / $sisaBulan);
        } else {
            $sisaHari = 0;
            $sisaMinggu = 0;
            $sisaBulan = 0;

            $rekomendasiHarian = $sisaDana;
            $rekomendasiMingguan = $sisaDana;
            $rekomendasiBulanan = $sisaDana;
        }

        if ($avgMonthlyNet <= 0) {
            $insightLevel = 'berat';
            $insightLabel = 'Berat';
            $insightMessage = 'Arus kas net bulanan Anda belum surplus. Perlu efisiensi pengeluaran atau perpanjang tenggat target.';
            $persenSurplus = null;
        } else {
            $persenSurplus = round(($rekomendasiBulanan / $avgMonthlyNet) * 100, 1);

            if ($persenSurplus <= 30) {
                $insightLevel = 'ringan';
                $insightLabel = 'Ringan';
                $insightMessage = "Hanya butuh {$persenSurplus}% dari rata-rata surplus bulanan Anda. Sangat nyaman dicapai!";
            } elseif ($persenSurplus <= 70) {
                $insightLevel = 'realistis';
                $insightLabel = 'Realistis';
                $insightMessage = "Membutuhkan {$persenSurplus}% dari rata-rata surplus bulanan Anda. Tetap konsisten menyisihkan dana.";
            } else {
                $insightLevel = 'berat';
                $insightLabel = 'Berat';
                $insightMessage = "Membutuhkan {$persenSurplus}% dari rata-rata surplus bulanan Anda. Pertimbangkan menaikkan tabungan bertahap atau menunda target.";
            }
        }

        return [
            'sisa_dana' => $sisaDana,
            'persentase' => $persentase,
            'sisa_hari' => $sisaHari,
            'sisa_minggu' => $sisaMinggu,
            'sisa_bulan' => $sisaBulan,
            'is_overdue' => $isOverdue,
            'is_due_today' => $isDueToday,
            'rekomendasi_harian' => (float) $rekomendasiHarian,
            'rekomendasi_mingguan' => (float) $rekomendasiMingguan,
            'rekomendasi_bulanan' => (float) $rekomendasiBulanan,
            'insight_level' => $insightLevel,
            'insight_label' => $insightLabel,
            'insight_message' => $insightMessage,
            'persen_surplus' => $persenSurplus,
        ];
    }
}

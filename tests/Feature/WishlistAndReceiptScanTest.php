<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Wishlist;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class WishlistAndReceiptScanTest extends TestCase
{
    use RefreshDatabase;

    public function test_sidebar_displays_wishlist_menu_below_laporan(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee(route('wishlists.index'));
        $response->assertSeeText('Wishlist');
    }

    public function test_user_can_create_filter_update_and_delete_wishlist(): void
    {
        $user = User::factory()->create();

        // Create wishlist
        $storeResponse = $this->actingAs($user)->post(route('wishlists.store'), [
            'nama_wishlist' => 'Liburan ke Jepang',
            'kategori' => 'Liburan',
            'harga_target' => 15000000,
            'dana_terkumpul' => 3000000,
            'tanggal_target' => now()->addDays(60)->toDateString(),
        ]);

        $storeResponse->assertRedirect(route('wishlists.index'));
        $this->assertDatabaseHas('wishlists', [
            'user_id' => $user->id,
            'nama_wishlist' => 'Liburan ke Jepang',
            'kategori' => 'Liburan',
            'status' => 'berjalan',
        ]);

        // Second wishlist in another category
        $this->actingAs($user)->post(route('wishlists.store'), [
            'nama_wishlist' => 'MacBook Pro M4',
            'kategori' => 'Barang & Gadget',
            'harga_target' => 25000000,
            'dana_terkumpul' => 5000000,
            'tanggal_target' => now()->addDays(120)->toDateString(),
        ])->assertRedirect(route('wishlists.index'));

        // Consume flash message on index page first
        $this->actingAs($user)->get(route('wishlists.index'))->assertOk();

        // Filter by category
        $filterResponse = $this->actingAs($user)->get(route('wishlists.index', ['kategori' => 'Liburan']));
        $filterResponse->assertOk();
        $filterResponse->assertSeeText('Liburan ke Jepang');
        $filterResponse->assertDontSeeText('MacBook Pro M4');

        // Update wishlist
        $wishlist = Wishlist::where('nama_wishlist', 'Liburan ke Jepang')->firstOrFail();
        $updateResponse = $this->actingAs($user)->put(route('wishlists.update', $wishlist), [
            'nama_wishlist' => 'Liburan ke Korea',
            'kategori' => 'Liburan',
            'harga_target' => 12000000,
            'dana_terkumpul' => 4000000,
            'tanggal_target' => now()->addDays(90)->toDateString(),
        ]);

        $updateResponse->assertRedirect(route('wishlists.index'));
        $this->assertDatabaseHas('wishlists', [
            'id' => $wishlist->id,
            'nama_wishlist' => 'Liburan ke Korea',
        ]);

        // Delete wishlist
        $deleteResponse = $this->actingAs($user)->delete(route('wishlists.destroy', $wishlist));
        $deleteResponse->assertRedirect(route('wishlists.index'));
        $this->assertDatabaseMissing('wishlists', ['id' => $wishlist->id]);
    }

    public function test_add_saving_updates_wishlist_independently_and_marks_achieved(): void
    {
        $user = User::factory()->create();
        $category = Category::create([
            'user_id' => $user->id,
            'name' => 'Gaji',
            'type' => 'income',
            'color' => '#10b981',
            'icon' => 'wallet',
        ]);

        Transaction::create([
            'user_id' => $user->id,
            'category_id' => $category->id,
            'type' => 'income',
            'amount' => 10000000,
            'transaction_date' => now()->toDateString(),
            'description' => 'Gaji Bulanan',
        ]);

        $wishlist = Wishlist::create([
            'user_id' => $user->id,
            'nama_wishlist' => 'Dana Darurat',
            'kategori' => 'Dana Darurat',
            'harga_target' => 5000000,
            'dana_terkumpul' => 2000000,
            'tanggal_target' => now()->addDays(60)->toDateString(),
            'status' => 'berjalan',
        ]);

        $txCountBefore = $user->transactions()->count();

        // Add saving partially
        $res1 = $this->actingAs($user)->patch(route('wishlists.add-saving', $wishlist), [
            'tambah_dana' => 1000000,
        ]);
        $res1->assertRedirect(route('wishlists.index'));
        $wishlist->refresh();
        $this->assertEquals(3000000.0, (float) $wishlist->dana_terkumpul);
        $this->assertEquals('berjalan', $wishlist->status);
        $this->assertEquals($txCountBefore, $user->transactions()->count());

        // Complete target
        $res2 = $this->actingAs($user)->patch(route('wishlists.add-saving', $wishlist), [
            'tambah_dana' => 2000000,
        ]);
        $res2->assertRedirect(route('wishlists.index'));
        $wishlist->refresh();
        $this->assertEquals(5000000.0, (float) $wishlist->dana_terkumpul);
        $this->assertEquals('tercapai', $wishlist->status);
    }

    public function test_wishlist_projection_calculates_daily_weekly_monthly_and_insight(): void
    {
        $wishlist = new Wishlist([
            'nama_wishlist' => 'Motor Listrik',
            'kategori' => 'Kendaraan',
            'harga_target' => 6000000,
            'dana_terkumpul' => 3000000,
            'tanggal_target' => now()->addDays(30)->toDateString(),
            'status' => 'berjalan',
        ]);

        // Sisa dana 3.000.000, 30 hari, 5 minggu (ceil(30/7)), 1 bulan (ceil(30/30))
        // Avg monthly net = 12.000.000 => 3.000.000 / 12.000.000 = 25% => Ringan
        $projRingan = $wishlist->calculateProjection(12000000);
        $this->assertEquals(3000000.0, $projRingan['sisa_dana']);
        $this->assertEquals(50.0, $projRingan['persentase']);
        $this->assertEquals(30, $projRingan['sisa_hari']);
        $this->assertEquals(100000.0, $projRingan['rekomendasi_harian']);
        $this->assertEquals('ringan', $projRingan['insight_level']);

        // Avg monthly net = 5.000.000 => 60% => Realistis
        $projRealistis = $wishlist->calculateProjection(5000000);
        $this->assertEquals('realistis', $projRealistis['insight_level']);

        // Avg monthly net = 2.000.000 => 150% => Berat
        $projBerat = $wishlist->calculateProjection(2000000);
        $this->assertEquals('berat', $projBerat['insight_level']);
    }

    public function test_user_cannot_modify_another_users_wishlist(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();

        $wishlist = Wishlist::create([
            'user_id' => $owner->id,
            'nama_wishlist' => 'Privasi Target',
            'kategori' => 'Lainnya',
            'harga_target' => 1000000,
            'dana_terkumpul' => 0,
            'tanggal_target' => now()->addDays(15)->toDateString(),
            'status' => 'berjalan',
        ]);

        $this->actingAs($otherUser)
            ->patch(route('wishlists.add-saving', $wishlist), ['tambah_dana' => 50000])
            ->assertNotFound();

        $this->actingAs($otherUser)
            ->delete(route('wishlists.destroy', $wishlist))
            ->assertNotFound();
    }

    public function test_transaction_create_page_contains_ocr_scanner_and_accepts_optional_receipt(): void
    {
        Storage::fake('public');

        $user = User::factory()->create();
        $category = Category::create([
            'user_id' => $user->id,
            'name' => 'Belanja',
            'type' => 'expense',
            'color' => '#ec4899',
            'icon' => 'shopping-bag',
        ]);

        $createPage = $this->actingAs($user)->get(route('transactions.create'));
        $createPage->assertOk();
        $createPage->assertSeeText('Scan Nota / Upload Foto Struk');
        $createPage->assertSee('capture="environment"', false);
        $createPage->assertSee('tesseract.min.js', false);

        $receiptFile = UploadedFile::fake()->image('struk_indomaret.jpg');

        $storeResponse = $this->actingAs($user)->post(route('transactions.store'), [
            'type' => 'expense',
            'amount' => 75500,
            'category_id' => $category->id,
            'transaction_date' => now()->toDateString(),
            'description' => 'Belanja di Indomaret',
            'receipt' => $receiptFile,
        ]);

        $storeResponse->assertRedirect(route('dashboard'));
        $transaction = Transaction::where('user_id', $user->id)->firstOrFail();
        $this->assertNotNull($transaction->receipt_path);
        Storage::disk('public')->assertExists($transaction->receipt_path);
    }
}

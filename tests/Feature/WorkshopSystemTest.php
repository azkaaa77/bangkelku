<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Mechanic;
use App\Models\Product;
use App\Models\ServicePackage;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class WorkshopSystemTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_pages_render_successfully(): void
    {
        $category = Category::factory()->create(['name' => 'Pelumas', 'slug' => 'pelumas']);
        $product = Product::factory()->create(['category_id' => $category->id, 'name' => 'Motul 7100']);
        ServicePackage::factory()->create(['name' => 'Servis Ringan']);

        $this->get('/')->assertOk()->assertSee('PERAWATAN PRESISI');
        $this->get('/products')->assertOk()->assertSee($product->name);
        $this->get('/katalog/'.$product->slug)->assertOk()->assertSee($product->name);
        $this->get('/keranjang')->assertOk()->assertSee('KERANJANG');
        $this->get('/products?partial=1&q=Motul', ['Accept' => 'application/json'])
            ->assertOk()
            ->assertJsonFragment(['count' => 1]);
    }

    public function test_guest_cannot_checkout_or_submit_review_but_authenticated_customer_can(): void
    {
        $category = Category::factory()->create();
        $product = Product::factory()->create([
            'category_id' => $category->id,
            'price' => 150000,
            'stock' => 10,
        ]);

        $this->post('/cart/add', ['type' => 'product', 'id' => $product->id, 'quantity' => 2])
            ->assertOk()
            ->assertJsonFragment(['count' => 2, 'total' => 300000]);

        $this->post('/checkout', [
            'customer_name' => 'Budi',
            'customer_phone' => '08123456789',
        ])->assertRedirect('/login');

        $this->post('/reviews', [
            'rating' => 5,
            'comment' => 'Pelayanan sangat baik dan cepat.',
        ])->assertRedirect('/login');

        $customer = User::factory()->create(['role' => 'customer', 'phone' => '081234567890']);

        $response = $this->actingAs($customer)
            ->withSession(['cart' => ["product:{$product->id}" => ['type' => 'product', 'id' => $product->id, 'quantity' => 2]]])
            ->post('/checkout', [
                'customer_name' => $customer->name,
                'customer_phone' => '081234567890',
            ]);

        $transaction = Transaction::first();
        $this->assertNotNull($transaction);
        $this->assertSame(300000, $transaction->total_amount);
        $response->assertRedirect(route('orders.confirmation', $transaction->invoice_code));

        $this->actingAs($customer)
            ->post('/reviews', [
                'rating' => 5,
                'comment' => 'Pengerjaan presisi dan harga transparan.',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('reviews', [
            'user_id' => $customer->id,
            'rating' => 5,
        ]);
    }

    public function test_pesanan_saya_requires_authentication(): void
    {
        $this->get('/pesanan')->assertRedirect('/login');
    }

    public function test_admin_rbac_product_upload_and_atomic_stock_deduction(): void
    {
        Storage::fake('public');

        $customer = User::factory()->create(['role' => 'customer']);
        $this->actingAs($customer)->get('/admin')->assertForbidden();

        $admin = User::factory()->create(['role' => 'admin']);
        $category = Category::factory()->create();

        $this->actingAs($admin)->get('/admin')->assertOk();

        $file = UploadedFile::fake()->image('part.jpg', 400, 300);
        $this->actingAs($admin)->post('/admin/products', [
            'category_id' => $category->id,
            'sku' => 'TEST-SKU-01',
            'name' => 'Kampas Rem Racing',
            'brand' => 'Brembo',
            'price' => 250000,
            'stock' => 8,
            'min_stock' => 3,
            'is_active' => 1,
            'image' => $file,
        ])->assertRedirect();

        $product = Product::where('sku', 'TEST-SKU-01')->firstOrFail();
        $this->assertNotNull($product->image_path);
        Storage::disk('public')->assertExists($product->image_path);

        $tx = Transaction::create([
            'invoice_code' => 'INV-STK-9999',
            'user_id' => $customer->id,
            'type' => 'sparepart',
            'status' => 'pending_wa',
            'payment_status' => 'unpaid',
            'customer_name' => 'Pelanggan Uji',
            'customer_phone' => '08123450000',
            'total_amount' => 750000,
        ]);
        $tx->items()->create([
            'product_id' => $product->id,
            'item_type' => 'product',
            'item_name' => $product->name,
            'unit_price' => 250000,
            'quantity' => 3,
            'subtotal' => 750000,
        ]);

        $this->actingAs($admin)->patch(route('admin.transactions.status', $tx), [
            'status' => 'proses',
            'payment_status' => 'unpaid',
        ])->assertRedirect();

        $this->assertSame(5, $product->fresh()->stock);
        $this->assertNotNull($tx->fresh()->stock_deducted_at);

        $this->actingAs($admin)->delete(route('admin.products.destroy', $product))->assertRedirect();
        Storage::disk('public')->assertMissing($product->image_path);
    }

    public function test_mechanic_photo_upload_and_pesanan_saya_display(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create(['role' => 'admin']);
        $owner = User::factory()->create(['role' => 'customer', 'phone' => '081200001111']);

        $photo = UploadedFile::fake()->image('mech.jpg', 300, 300);
        $this->actingAs($admin)->post('/admin/mechanics', [
            'name' => 'Budi Santoso',
            'specialty' => 'Mesin',
            'phone' => '081233334444',
            'is_active' => 1,
            'photo' => $photo,
        ])->assertRedirect();

        $mechanic = Mechanic::where('name', 'Budi Santoso')->firstOrFail();
        $this->assertNotNull($mechanic->photo_path);
        Storage::disk('public')->assertExists($mechanic->photo_path);

        Transaction::create([
            'invoice_code' => 'INV-ORD-0001',
            'user_id' => $owner->id,
            'mechanic_id' => $mechanic->id,
            'type' => 'service',
            'status' => 'proses',
            'payment_status' => 'unpaid',
            'customer_name' => $owner->name,
            'customer_phone' => $owner->phone,
            'total_amount' => 125000,
        ]);

        $this->actingAs($owner)
            ->get('/pesanan')
            ->assertOk()
            ->assertSee('INV-ORD-0001')
            ->assertSee('Budi Santoso')
            ->assertSee('081233334444')
            ->assertSee('081200001111');
    }

    public function test_admin_dashboard_buckets_orders_in_asia_jakarta_timezone(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $jakartaMidnightPlus = now('Asia/Jakarta')->startOfDay()->addMinutes(30);
        $utcStoredTime = $jakartaMidnightPlus->copy()->setTimezone(config('app.timezone', 'UTC'));

        $tx = Transaction::create([
            'invoice_code' => 'INV-JKT-0001',
            'type' => 'service',
            'status' => 'antre',
            'payment_status' => 'unpaid',
            'customer_name' => 'Pelanggan Jakarta',
            'customer_phone' => '081200009999',
            'total_amount' => 100000,
        ]);
        $tx->timestamps = false;
        $tx->created_at = $utcStoredTime;
        $tx->updated_at = $utcStoredTime;
        $tx->save();

        $response = $this->actingAs($admin)->get('/admin');
        $response->assertOk()->assertHeader('Cache-Control', 'max-age=0, must-revalidate, no-cache, no-store, private');

        $dailyTrend = $response->viewData('dailyTrend');
        $todayBucket = collect($dailyTrend)->last();
        $this->assertSame($jakartaMidnightPlus->format('d/m'), $todayBucket['label']);
        $this->assertSame(1, $todayBucket['orders']);
    }
}

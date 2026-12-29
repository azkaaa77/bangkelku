<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\InvoiceTimeline;
use App\Models\Mechanic;
use App\Models\Product;
use App\Models\Review;
use App\Models\ServicePackage;
use App\Models\Transaction;
use App\Models\TransactionItem;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@ateliermotor.id'],
            [
                'name' => 'Kepala Bengkel',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '081234567890',
            ]
        );

        User::updateOrCreate(
            ['email' => 'kasir@ateliermotor.id'],
            [
                'name' => 'Service Advisor',
                'password' => Hash::make('password'),
                'role' => 'kasir',
                'phone' => '081234567891',
            ]
        );

        $customer = User::updateOrCreate(
            ['email' => 'pelanggan@ateliermotor.id'],
            [
                'name' => 'Raka Pratama',
                'password' => Hash::make('password'),
                'role' => 'customer',
                'phone' => '081298765432',
            ]
        );

        $categories = [
            ['name' => 'Pelumas & Oli', 'slug' => 'pelumas-oli', 'description' => 'Oli mesin sintetik penuh, oli gardan, dan cairan pendingin.'],
            ['name' => 'Sistem Pengereman', 'slug' => 'sistem-pengereman', 'description' => 'Kampas rem, cakram, dan minyak rem DOT 4.'],
            ['name' => 'Pengapian & Filter', 'slug' => 'pengapian-filter', 'description' => 'Busi iridium, filter udara, dan filter oli presisi.'],
            ['name' => 'Rantai & Transmisi', 'slug' => 'rantai-transmisi', 'description' => 'Rantai O-ring, gir set, roller, dan V-belt CVT.'],
        ];

        $categoryMap = [];
        foreach ($categories as $item) {
            $categoryMap[$item['slug']] = Category::updateOrCreate(['slug' => $item['slug']], $item);
        }

        $products = [
            [
                'category_id' => $categoryMap['pelumas-oli']->id,
                'sku' => 'OLI-MTL-7100',
                'name' => 'Motul 7100 4T 10W-40 1L',
                'slug' => 'motul-7100-4t-10w-40-1l',
                'brand' => 'Motul',
                'description' => 'Oli mesin ester sintetik penuh untuk motor sport dan harian performa tinggi.',
                'price' => 195000,
                'stock' => 24,
                'min_stock' => 6,
            ],
            [
                'category_id' => $categoryMap['pelumas-oli']->id,
                'sku' => 'OLI-SHL-AX7',
                'name' => 'Shell Advance AX7 Scooter 10W-40 0.8L',
                'slug' => 'shell-advance-ax7-scooter',
                'brand' => 'Shell',
                'description' => 'Pelumas semi-sintetik khusus motor matik dengan perlindungan keausan katup.',
                'price' => 72000,
                'stock' => 30,
                'min_stock' => 8,
            ],
            [
                'category_id' => $categoryMap['sistem-pengereman']->id,
                'sku' => 'REM-BRM-07',
                'name' => 'Brembo Kampas Rem Sintered Front',
                'slug' => 'brembo-kampas-rem-sintered-front',
                'brand' => 'Brembo',
                'description' => 'Kampas rem sintered dengan daya cengkeram stabil di suhu tinggi maupun basah.',
                'price' => 420000,
                'stock' => 4,
                'min_stock' => 5,
            ],
            [
                'category_id' => $categoryMap['sistem-pengereman']->id,
                'sku' => 'REM-MTL-DOT4',
                'name' => 'Motul DOT 4 LV Brake Fluid 500ml',
                'slug' => 'motul-dot-4-lv-brake-fluid',
                'brand' => 'Motul',
                'description' => 'Minyak rem titik didih tinggi untuk sistem pengereman ABS dan non-ABS.',
                'price' => 115000,
                'stock' => 16,
                'min_stock' => 5,
            ],
            [
                'category_id' => $categoryMap['pengapian-filter']->id,
                'sku' => 'BUS-NGK-CR8EIX',
                'name' => 'NGK Iridium IX CR8EIX',
                'slug' => 'ngk-iridium-ix-cr8eix',
                'brand' => 'NGK',
                'description' => 'Busi elektroda iridium untuk pembakaran lebih fokus dan respons gas tajam.',
                'price' => 135000,
                'stock' => 18,
                'min_stock' => 5,
            ],
            [
                'category_id' => $categoryMap['rantai-transmisi']->id,
                'sku' => 'RNT-DID-520VX3',
                'name' => 'DID 520VX3 X-Ring Gold Chain 120L',
                'slug' => 'did-520vx3-x-ring-gold-chain',
                'brand' => 'DID',
                'description' => 'Rantai X-ring dengan gesekan rendah dan umur pakai panjang untuk motor 250cc ke atas.',
                'price' => 890000,
                'stock' => 7,
                'min_stock' => 3,
            ],
        ];

        foreach ($products as $prod) {
            Product::updateOrCreate(['sku' => $prod['sku']], $prod + ['is_active' => true]);
        }

        $packages = [
            [
                'name' => 'Servis Ringan & Injeksi',
                'slug' => 'servis-ringan-injeksi',
                'description' => 'Pembersihan throttle body, kalibrasi sensor injeksi, cek tekanan ban, dan penyetelan rantai atau CVT.',
                'price' => 125000,
                'estimated_minutes' => 45,
            ],
            [
                'name' => 'Ganti Oli & Filter Presisi',
                'slug' => 'ganti-oli-filter-presisi',
                'description' => 'Pengurasan oli mesin, penggantian filter oli, pembersihan saringan kasa, serta inspeksi kebocoran seal.',
                'price' => 65000,
                'estimated_minutes' => 30,
            ],
            [
                'name' => 'Servis Besar & Overhaul Top End',
                'slug' => 'servis-besar-top-end',
                'description' => 'Pembersihan ruang bakar, skir klep, pemeriksaan piston serta ring, dan penyetelan celah katup sesuai spesifikasi pabrikan.',
                'price' => 450000,
                'estimated_minutes' => 180,
            ],
            [
                'name' => 'Tune Up CVT & Pengereman',
                'slug' => 'tune-up-cvt-pengereman',
                'description' => 'Pembersihan rumah roller, kampas ganda, pengecekan V-belt, serta bleeding minyak rem depan dan belakang.',
                'price' => 150000,
                'estimated_minutes' => 60,
            ],
        ];

        foreach ($packages as $pkg) {
            ServicePackage::updateOrCreate(['slug' => $pkg['slug']], $pkg + ['is_active' => true]);
        }

        $mechanic = Mechanic::updateOrCreate(
            ['name' => 'Hendra Wijaya'],
            ['specialty' => 'Mesin & Injeksi', 'phone' => '081222334455', 'is_active' => true]
        );
        Mechanic::updateOrCreate(
            ['name' => 'Dimas Saputra'],
            ['specialty' => 'Kelistrikan & Suspensi', 'phone' => '081222334456', 'is_active' => true]
        );

        $sampleTx = Transaction::firstOrCreate(
            ['invoice_code' => 'INV-8F4K-92QX'],
            [
                'user_id' => $customer->id,
                'mechanic_id' => $mechanic->id,
                'type' => 'mixed',
                'status' => 'proses',
                'payment_status' => 'unpaid',
                'customer_name' => $customer->name,
                'customer_phone' => $customer->phone,
                'complaint' => 'Tarikan bawah terasa berat saat mesin panas.',
                'total_amount' => 320000,
            ]
        );

        if ($sampleTx->items()->count() === 0) {
            TransactionItem::create([
                'transaction_id' => $sampleTx->id,
                'product_id' => Product::where('sku', 'OLI-MTL-7100')->value('id'),
                'item_type' => 'product',
                'item_name' => 'Motul 7100 4T 10W-40 1L',
                'unit_price' => 195000,
                'quantity' => 1,
                'subtotal' => 195000,
            ]);
            TransactionItem::create([
                'transaction_id' => $sampleTx->id,
                'service_package_id' => ServicePackage::where('slug', 'servis-ringan-injeksi')->value('id'),
                'item_type' => 'service',
                'item_name' => 'Servis Ringan & Injeksi',
                'unit_price' => 125000,
                'quantity' => 1,
                'subtotal' => 125000,
            ]);

            InvoiceTimeline::create([
                'transaction_id' => $sampleTx->id,
                'user_id' => $admin->id,
                'status' => 'antre',
                'title' => 'Unit diterima di bengkel',
                'description' => 'Motor masuk antrean pemeriksaan awal oleh Service Advisor.',
            ]);
            InvoiceTimeline::create([
                'transaction_id' => $sampleTx->id,
                'user_id' => $admin->id,
                'status' => 'proses',
                'title' => 'Pengerjaan dimulai',
                'description' => 'Mekanik Hendra Wijaya sedang membersihkan throttle body dan mengganti oli.',
            ]);
        }

        if (Review::count() === 0) {
            Review::create([
                'user_id' => $customer->id,
                'rating' => 5,
                'comment' => 'Pengerjaan rapi, estimasi biaya jelas sebelum dibongkar, dan status servis bisa dipantau langsung lewat kode invoice.',
                'is_approved' => true,
            ]);
        }
    }
}

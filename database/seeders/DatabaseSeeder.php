<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use App\Models\Voucher;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@forit.test'],
            ['name' => 'Admin ForIT', 'password' => 'password']
        );

        $categories = collect([
            ['name' => 'Stiker', 'slug' => 'stiker', 'icon' => 'sticker', 'sort_order' => 1],
            ['name' => 'Label', 'slug' => 'label', 'icon' => 'tag', 'sort_order' => 2],
            ['name' => 'Banner', 'slug' => 'banner', 'icon' => 'flag', 'sort_order' => 3],
            ['name' => 'Poster', 'slug' => 'poster', 'icon' => 'photo', 'sort_order' => 4],
            ['name' => 'Brosur', 'slug' => 'brosur', 'icon' => 'document', 'sort_order' => 5],
            ['name' => 'Buku', 'slug' => 'buku', 'icon' => 'book', 'sort_order' => 6],
            ['name' => 'Kartu Nama', 'slug' => 'kartu-nama', 'icon' => 'card', 'sort_order' => 7],
            ['name' => 'Merchandise', 'slug' => 'merchandise', 'icon' => 'gift', 'sort_order' => 8],
            ['name' => 'Print Dokumen', 'slug' => 'print-dokumen', 'icon' => 'printer', 'sort_order' => 9],
        ])->mapWithKeys(fn ($c) => [$c['slug'] => Category::updateOrCreate(['slug' => $c['slug']], $c)]);

        $stiker = Product::updateOrCreate(
            ['slug' => 'stiker-vinyl-die-cut'],
            [
                'category_id' => $categories['stiker']->id,
                'name' => 'Stiker Vinyl Die Cut Anti Air',
                'images' => ['/images/products/image.png'],
                'unit' => 'lembar',
                'description' => "Stiker Vinyl Die Cut ForIT dicetak menggunakan tinta eco-solvent resolusi tinggi sehingga warna lebih pekat, tahan gores, dan tidak luntur saat terkena air atau dimasukkan ke dalam lemari pendingin.\n\nSetiap lembar dipotong putus (die-cut) mengikuti kontur desain Anda dengan presisi mesin plotter otomatis.",
                'specs' => "Bahan: Vinyl Susu / Transparan / Chromo\nResolusi Rekomendasi: 300 DPI (Mode CMYK)\nKetahanan: Anti air & tahan suhu dingin\nEstimasi Pengerjaan: 1 hari kerja setelah file siap cetak",
                'lead_time_days' => 1,
                'sold_count' => 15400,
                'is_active' => true,
            ]
        );

        if ($stiker->variants()->count() === 0) {
            $stikerVariants = [
                ['Vinyl Susu (Anti Air)', '5×5 cm', 'Doff', 90, 90, 15000, [[1, 500, 250], [501, 1000, 230], [1001, null, 200]]],
                ['Vinyl Susu (Anti Air)', '5×5 cm', 'Glossy', 90, 90, 15000, [[1, 500, 250], [501, 1000, 230], [1001, null, 200]]],
                ['Vinyl Susu (Anti Air)', '7×7 cm', 'Doff', 50, 50, 15000, [[1, 500, 420], [501, 1000, 380], [1001, null, 340]]],
                ['Vinyl Transparan', '5×5 cm', 'Tanpa Laminasi', 90, 90, 20000, [[1, 500, 275], [501, 1000, 250], [1001, null, 220]]],
                ['Stiker Chromo', '5×5 cm', 'Glossy', 90, 90, 10000, [[1, 500, 180], [501, 1000, 160], [1001, null, 140]]],
                ['Kraft Coklat', '5×5 cm', 'Tanpa Laminasi', 90, 90, 12000, [[1, 500, 210], [501, 1000, 190], [1001, null, 170]]],
            ];

            foreach ($stikerVariants as [$mat, $size, $fin, $min, $mult, $finPrice, $tiers]) {
                $v = $stiker->variants()->create([
                    'material' => $mat,
                    'size' => $size,
                    'finishing' => $fin,
                    'min_order' => $min,
                    'multiple' => $mult,
                    'finishing_price' => $finPrice,
                    'finishing_unit' => 'per_order',
                    'weight_gram' => 2,
                ]);
                foreach ($tiers as [$minQ, $maxQ, $price]) {
                    $v->priceTiers()->create(['min_qty' => $minQ, 'max_qty' => $maxQ, 'unit_price' => $price]);
                }
            }
        }

        $stiker->buildAxesFromLegacyVariants();

        $catalog = [
            [
                'slug' => 'kartu-nama-art-carton-260g',
                'cat' => 'kartu-nama',
                'name' => 'Kartu Nama Art Carton 260g',
                'unit' => 'box',
                'sold' => 4200,
                'desc' => 'Kartu nama cetak 1 atau 2 sisi isi 100 lembar per box dengan opsi laminasi doff/glossy agar tampilan lebih profesional.',
                'variants' => [
                    ['Art Carton 260g', '9×5.5 cm', 'Doff', 1, 1, 5000, [[1, 4, 45000], [5, 19, 38000], [20, null, 32000]]],
                    ['Art Carton 260g', '9×5.5 cm', 'Glossy', 1, 1, 5000, [[1, 4, 45000], [5, 19, 38000], [20, null, 32000]]],
                    ['BW Carton 250g', '9×5.5 cm', 'Tanpa Laminasi', 1, 1, 0, [[1, 4, 48000], [5, null, 40000]]],
                ],
            ],
            [
                'slug' => 'x-banner-60x160-flexi',
                'cat' => 'banner',
                'name' => 'X-Banner 60×160 cm + Rangka',
                'unit' => 'pcs',
                'sold' => 3100,
                'desc' => 'Paket cetak X-Banner ukuran 60×160 cm lengkap dengan rangka aluminium kokoh dan tas penyimpanan.',
                'variants' => [
                    ['Flexi China 280g', '60×160 cm', 'Mata Ayam', 1, 1, 0, [[1, 4, 75000], [5, 19, 68000], [20, null, 60000]]],
                    ['Albatros + Laminasi', '60×160 cm', 'Doff', 1, 1, 10000, [[1, 4, 115000], [5, null, 105000]]],
                ],
            ],
            [
                'slug' => 'brosur-a5-art-paper-150g',
                'cat' => 'brosur',
                'name' => 'Brosur A5 Art Paper 150g',
                'unit' => 'lembar',
                'sold' => 8900,
                'desc' => 'Brosur promosi ukuran A5 full color dengan kertas Art Paper 150g mengkilap dan tajam untuk sebaran event maupun menu.',
                'variants' => [
                    ['Art Paper 150g (1 Sisi)', 'A5 (14.8×21 cm)', 'Tanpa Laminasi', 100, 100, 0, [[100, 499, 750], [500, 999, 550], [1000, null, 380]]],
                    ['Art Paper 150g (2 Sisi)', 'A5 (14.8×21 cm)', 'Tanpa Laminasi', 100, 100, 0, [[100, 499, 1100], [500, 999, 850], [1000, null, 600]]],
                ],
            ],
            [
                'slug' => 'label-kemasan-botol-tahan-air',
                'cat' => 'label',
                'name' => 'Label Kemasan Botol Minuman',
                'unit' => 'lembar',
                'sold' => 6700,
                'desc' => 'Label khusus botol kopi, jus, dan frozen food. Tahan basah, perekat kuat, dan warna tajam.',
                'variants' => [
                    ['Vinyl Susu (Anti Air)', '5×12 cm', 'Glossy', 50, 50, 10000, [[50, 249, 650], [250, 999, 520], [1000, null, 450]]],
                    ['Vinyl Transparan', '5×12 cm', 'Tanpa Laminasi', 50, 50, 12000, [[50, 249, 700], [250, null, 580]]],
                ],
            ],
            [
                'slug' => 'poster-a3-art-carton',
                'cat' => 'poster',
                'name' => 'Poster A3+ Art Carton 260g',
                'unit' => 'lembar',
                'sold' => 2300,
                'desc' => 'Poster indoor ukuran A3+ (32×48 cm) tajam untuk display toko, kafe, atau event kampus.',
                'variants' => [
                    ['Art Carton 260g', 'A3+ (32×48 cm)', 'Tanpa Laminasi', 5, 5, 0, [[5, 24, 6500], [25, 99, 5200], [100, null, 4200]]],
                    ['Art Carton 260g', 'A3+ (32×48 cm)', 'Doff', 5, 5, 15000, [[5, 24, 6500], [25, null, 5200]]],
                ],
            ],
            [
                'slug' => 'mug-keramik-custom-sablon',
                'cat' => 'merchandise',
                'name' => 'Mug Keramik Custom Full Print',
                'unit' => 'pcs',
                'sold' => 1850,
                'desc' => 'Mug keramik SNI 11 oz cetak sublimasi full color, cocok untuk souvenir perusahaan dan hampers.',
                'variants' => [
                    ['Keramik Putih Coating', '11 oz Standar', 'Box Putih', 1, 1, 2500, [[1, 11, 28000], [12, 49, 23000], [50, null, 19500]]],
                ],
            ],
            [
                'slug' => 'print-dokumen-a4-hvs',
                'cat' => 'print-dokumen',
                'name' => 'Print Dokumen A4 HVS 80g',
                'unit' => 'lembar',
                'sold' => 12100,
                'desc' => 'Cetak dokumen, modul pelatihan, dan proposal bisnis cepat dengan pilihan jilid spiral.',
                'variants' => [
                    ['HVS 80g Hitam Putih', 'A4', 'Tanpa Jilid', 10, 1, 0, [[10, 99, 350], [100, 499, 280], [500, null, 220]]],
                    ['HVS 80g Full Color', 'A4', 'Jilid Spiral', 10, 1, 12000, [[10, 99, 1200], [100, null, 950]]],
                ],
            ],
        ];

        foreach ($catalog as $item) {
            $p = Product::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'category_id' => $categories[$item['cat']]->id,
                    'name' => $item['name'],
                    'images' => ['/images/products/image.png'],
                    'unit' => $item['unit'],
                    'description' => $item['desc'],
                    'lead_time_days' => 1,
                    'sold_count' => $item['sold'],
                    'is_active' => true,
                ]
            );
            if ($p->variants()->count() === 0) {
                foreach ($item['variants'] as [$mat, $size, $fin, $min, $mult, $finPrice, $tiers]) {
                    $v = $p->variants()->create([
                        'material' => $mat,
                        'size' => $size,
                        'finishing' => $fin,
                        'min_order' => $min,
                        'multiple' => $mult,
                        'finishing_price' => $finPrice,
                        'finishing_unit' => 'per_order',
                        'weight_gram' => 15,
                    ]);
                    foreach ($tiers as [$minQ, $maxQ, $price]) {
                        $v->priceTiers()->create(['min_qty' => $minQ, 'max_qty' => $maxQ, 'unit_price' => $price]);
                    }
                }
            }
            $p->buildAxesFromLegacyVariants();
        }

        Voucher::updateOrCreate(
            ['code' => 'UMKM15'],
            ['type' => 'fixed', 'value' => 15000, 'min_spend' => 100000, 'quota' => 100, 'used_count' => 40, 'expires_at' => now()->addMonths(6), 'is_active' => true]
        );
        Voucher::updateOrCreate(
            ['code' => 'GRATISONGKIR'],
            ['type' => 'fixed', 'value' => 18000, 'min_spend' => 150000, 'quota' => 50, 'used_count' => 12, 'expires_at' => now()->addMonths(6), 'is_active' => true]
        );

        $sampleOrder = Order::firstOrCreate(
            ['order_code' => 'FIT-20261214-0842'],
            [
                'customer_name' => 'Raka Pratama (Kopi Seduh)',
                'customer_phone' => '0812-3456-7890',
                'customer_email' => 'raka@kopiseduh.id',
                'shipping_address' => 'Jl. Braga No. 45, Sumur Bandung',
                'city_name' => 'Kota Bandung',
                'district_name' => 'Sumur Bandung',
                'courier' => 'JNE Reguler (2-3 hari)',
                'shipping_cost' => 18000,
                'voucher_code' => 'UMKM15',
                'discount_amount' => 15000,
                'subtotal' => 235000,
                'total' => 238000,
                'status' => 'produksi',
                'payment_status' => 'paid',
            ]
        );

        if ($sampleOrder->items()->count() === 0) {
            $firstVar = $stiker->variants()->first();
            OrderItem::create([
                'order_id' => $sampleOrder->id,
                'product_id' => $stiker->id,
                'variant_id' => $firstVar?->id,
                'product_name' => $stiker->name,
                'variant_snapshot' => $firstVar ? $firstVar->label() : 'Vinyl Susu · 5×5 cm · Doff',
                'unit' => 'lembar',
                'qty' => 180,
                'unit_price' => 250,
                'finishing_total' => 15000,
                'subtotal' => 60000,
                'design_file_name' => 'desain_kopi_v2.pdf',
                'design_file_size' => 1258291,
                'file_status' => 'ok',
            ]);
            OrderItem::create([
                'order_id' => $sampleOrder->id,
                'product_id' => $stiker->id,
                'variant_id' => $firstVar?->id,
                'product_name' => 'Brosur A5 Art Paper 150g',
                'variant_snapshot' => 'Art Paper 150g (1 Sisi) · A5 · Tanpa Laminasi',
                'unit' => 'lembar',
                'qty' => 250,
                'unit_price' => 700,
                'finishing_total' => 0,
                'subtotal' => 175000,
                'design_file_name' => 'menu_promo_a5.pdf',
                'design_file_size' => 2450120,
                'file_status' => 'ok',
            ]);
        }
    }
}

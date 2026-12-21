<?php

namespace Tests\Feature;

use App\Livewire\CheckoutPage;
use App\Livewire\ProductDetailPage;
use App\Models\Order;
use App\Models\Product;
use App\Support\CartStore;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use InvalidArgumentException;
use Livewire\Livewire;
use Tests\TestCase;

class ForitFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    public function test_storefront_pages_render_ok(): void
    {
        $this->get('/')->assertOk()->assertSee('ForIT');
        $this->get('/katalog')->assertOk()->assertSee('Stiker Vinyl Die Cut Anti Air');
        $this->get('/produk/stiker-vinyl-die-cut')->assertOk()->assertSee('Upload File Desain');
        $this->get('/keranjang')->assertOk();
        $this->get('/lacak')->assertOk()->assertSee('Lacak Pesanan');
        $this->get('/masuk')->assertOk()->assertSee('Lanjut sebagai tamu');
        $this->get('/daftar')->assertOk()->assertSee('Lanjut sebagai tamu');
        $this->get('/admin/login')->assertOk();
    }

    public function test_variant_pricing_tiers_and_multiple_validation(): void
    {
        $product = Product::where('slug', 'stiker-vinyl-die-cut')->firstOrFail();
        $variant = $product->variants()->firstOrFail();

        $b180 = $variant->calculateBreakdown(180);
        $this->assertSame(250, $b180['unit_price']);
        $this->assertSame(45000, $b180['goods_total']);
        $this->assertSame(15000, $b180['finishing_total']);
        $this->assertSame(60000, $b180['subtotal']);

        // Tier 501-1000 @ Rp 230 (multiple 90 -> 540)
        $b540 = $variant->calculateBreakdown(540);
        $this->assertSame(230, $b540['unit_price']);

        $this->expectException(InvalidArgumentException::class);
        $variant->calculateBreakdown(91);
    }

    public function test_cart_voucher_and_guest_checkout_to_payment(): void
    {
        $stiker = Product::where('slug', 'stiker-vinyl-die-cut')->firstOrFail();
        $variant = $stiker->variants()->firstOrFail();

        // 720 * 230 + 15000 = 180.600 (qualifies for UMKM15 min spend 100.000)
        CartStore::add($variant->id, 720, 'designs/sample.pdf', 'desain.pdf', 1024);
        $this->assertNull(CartStore::applyVoucher('UMKM15'));

        $summary = CartStore::summary();
        $this->assertSame(180600, $summary['subtotal']);
        $this->assertSame(15000, $summary['discount']);
        $this->assertSame(165600, $summary['total_before_shipping']);

        Livewire::test(CheckoutPage::class)
            ->set('customer_name', 'Budi Santoso')
            ->set('customer_phone', '081234567890')
            ->set('shipping_address', 'Jl. Kenanga No. 9, Cimahi Selatan')
            ->set('courier_key', 'jne_reg')
            ->call('placeOrder')
            ->assertHasNoErrors();

        $order = Order::where('customer_name', 'Budi Santoso')->firstOrFail();
        $this->assertSame(165600 + 18000, $order->total);
        $this->assertSame('unpaid', $order->payment_status);
        $this->assertSame(0, CartStore::count());

        $this->post(route('payment.confirm', $order->order_code))
            ->assertRedirect(route('track', ['kode' => $order->order_code]));

        $order->refresh();
        $this->assertSame('paid', $order->payment_status);
        $this->assertSame('menunggu_cek_file', $order->status);
    }

    public function test_variation_axes_drive_pdp_price_stock_and_availability(): void
    {
        $product = Product::where('slug', 'stiker-vinyl-die-cut')->firstOrFail();
        $axes = $product->variationAxes()->with('options')->get();
        $this->assertCount(2, $axes);
        $this->assertSame(6, $product->variants()->count());

        $axis1 = $axes[0];
        $axis2 = $axes[1];
        $doff = $axis1->options->firstWhere('name', 'Vinyl Susu (Anti Air) · Doff');
        $sizeS = $axis2->options->firstWhere('name', '5×5 cm');
        $sizeL = $axis2->options->firstWhere('name', '7×7 cm');

        $component = Livewire::test(ProductDetailPage::class, ['slug' => $product->slug])
            ->call('selectOption', $axis1->id, $doff->id)
            ->call('selectOption', $axis2->id, $sizeL->id);

        $variant = $component->instance()->currentVariant();
        $this->assertNotNull($variant);
        $this->assertSame(420, $variant->basePrice());
        $this->assertSame(420, $variant->unitPriceForQty(90));
        $this->assertSame(380, $variant->unitPriceForQty(540));

        // kombinasi habis stok tidak bisa dipilih
        $variant->update(['stock' => 0]);
        $component = Livewire::test(ProductDetailPage::class, ['slug' => $product->slug]);
        $this->assertFalse($component->instance()->optionAvailable($axis2->id, $sizeL->id));
        $this->assertSame(180, $component->instance()->currentVariant()->basePrice());
    }

    public function test_combinations_sync_and_active_combination_requires_price_and_stock(): void
    {
        $product = Product::create([
            'category_id' => \App\Models\Category::firstOrFail()->id,
            'name' => 'Tes Variasi',
            'slug' => 'tes-variasi',
            'unit' => 'pcs',
        ]);
        $axis1 = $product->variationAxes()->create(['name' => 'Desain', 'sort_order' => 1]);
        $axis2 = $product->variationAxes()->create(['name' => 'Variasi', 'sort_order' => 2]);
        $axis1->options()->create(['name' => 'Desain 1', 'sort_order' => 1]);
        $axis1->options()->create(['name' => 'Desain 2', 'sort_order' => 2]);
        $axis2->options()->create(['name' => 'Double Tape 3MM', 'sort_order' => 1]);
        $axis2->options()->create(['name' => 'Screw Hole', 'sort_order' => 2]);

        $product->syncCombinations();
        $this->assertSame(4, $product->variants()->count());

        // hapus opsi -> kombinasinya ikut hilang saat sync
        $axis2->options()->where('name', 'Screw Hole')->delete();
        $product->syncCombinations();
        $this->assertSame(2, $product->variants()->count());

        $variant = $product->variants()->firstOrFail();
        $variant->update(['price' => 1000, 'stock' => 5]);
        $this->assertNull($variant->validateQty(5));
        $this->assertStringContainsString('Stok tersedia hanya 5', (string) $variant->validateQty(10));

        $this->expectException(\Illuminate\Validation\ValidationException::class);
        $variant->priceTiers()->create(['min_qty' => 1, 'max_qty' => null, 'unit_price' => 1200]);
    }

    public function test_admin_product_edit_form_renders_variation_builder(): void
    {
        $this->actingAs(\App\Models\User::firstOrFail());
        $product = Product::where('slug', 'stiker-vinyl-die-cut')->firstOrFail();

        $this->get("/admin/products/{$product->id}/edit")
            ->assertOk()
            ->assertSee('Variasi Produk')
            ->assertSee('Atur Semua')
            ->assertSee('Kombinasi');
    }
}

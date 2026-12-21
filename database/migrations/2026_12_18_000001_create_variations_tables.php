<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('variation_axes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('name', 40);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('variation_options', function (Blueprint $table) {
            $table->id();
            $table->foreignId('variation_axis_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('image_path')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::table('product_variants', function (Blueprint $table) {
            $table->foreignId('option_1_id')->nullable()->after('product_id')
                ->constrained('variation_options')->nullOnDelete();
            $table->foreignId('option_2_id')->nullable()->after('option_1_id')
                ->constrained('variation_options')->nullOnDelete();
            $table->string('sku', 60)->nullable()->after('option_2_id');
            $table->unsignedInteger('price')->default(0)->after('sku');
            $table->unsignedInteger('stock')->default(0)->after('price');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->unsignedInteger('min_order')->default(1)->after('unit');
            $table->unsignedInteger('multiple')->default(1)->after('min_order');
            $table->unsignedInteger('finishing_price')->default(0)->after('multiple');
            $table->string('finishing_unit', 20)->default('per_order')->after('finishing_price');
        });

        $this->migrateLegacyVariants();
    }

    /** Map each flat variant row to one combination: axis 1 = bahan + finishing, axis 2 = ukuran. */
    private function migrateLegacyVariants(): void
    {
        foreach (DB::table('products')->orderBy('id')->pluck('id') as $productId) {
            $variants = DB::table('product_variants')->where('product_id', $productId)->orderBy('id')->get();
            if ($variants->isEmpty()) {
                continue;
            }

            $first = $variants->first();
            DB::table('products')->where('id', $productId)->update([
                'min_order' => $first->min_order,
                'multiple' => $first->multiple,
                'finishing_price' => $first->finishing_price,
                'finishing_unit' => $first->finishing_unit,
            ]);

            $axis1 = DB::table('variation_axes')->insertGetId([
                'product_id' => $productId,
                'name' => 'Bahan / Finishing',
                'sort_order' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $axis2 = DB::table('variation_axes')->insertGetId([
                'product_id' => $productId,
                'name' => 'Ukuran',
                'sort_order' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $opts1 = [];
            $opts2 = [];

            foreach ($variants as $variant) {
                $name1 = trim(trim((string) $variant->material) . ' · ' . trim((string) $variant->finishing), ' ·') ?: 'Standar';
                $name2 = trim((string) $variant->size) ?: 'Standar';

                $opts1[$name1] ??= DB::table('variation_options')->insertGetId([
                    'variation_axis_id' => $axis1,
                    'name' => $name1,
                    'sort_order' => count($opts1) + 1,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
                $opts2[$name2] ??= DB::table('variation_options')->insertGetId([
                    'variation_axis_id' => $axis2,
                    'name' => $name2,
                    'sort_order' => count($opts2) + 1,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $price = DB::table('price_tiers')->where('variant_id', $variant->id)->orderBy('min_qty')->value('unit_price') ?? 0;

                DB::table('product_variants')->where('id', $variant->id)->update([
                    'option_1_id' => $opts1[$name1],
                    'option_2_id' => $opts2[$name2],
                    'price' => $price,
                    'stock' => 1000,
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn(['min_order', 'multiple', 'finishing_price', 'finishing_unit']);
        });

        Schema::table('product_variants', function (Blueprint $table) {
            $table->dropConstrainedForeignId('option_1_id');
            $table->dropConstrainedForeignId('option_2_id');
            $table->dropColumn(['sku', 'price', 'stock']);
        });

        Schema::dropIfExists('variation_options');
        Schema::dropIfExists('variation_axes');
    }
};

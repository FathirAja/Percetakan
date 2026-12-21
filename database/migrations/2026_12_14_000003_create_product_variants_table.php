<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('product_variants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('material');
            $table->string('size');
            $table->string('finishing')->default('Tanpa Laminasi');
            $table->unsignedInteger('min_order')->default(1);
            $table->unsignedInteger('multiple')->default(1);
            $table->unsignedInteger('finishing_price')->default(0);
            $table->string('finishing_unit', 20)->default('per_order');
            $table->unsignedInteger('weight_gram')->default(10);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('product_variants');
    }
};

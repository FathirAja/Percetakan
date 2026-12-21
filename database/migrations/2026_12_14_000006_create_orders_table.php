<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_code', 40)->unique();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('customer_name');
            $table->string('customer_phone', 30);
            $table->string('customer_email')->nullable();
            $table->text('shipping_address');
            $table->string('city_name', 120);
            $table->string('district_name', 120);
            $table->string('courier', 60);
            $table->unsignedInteger('shipping_cost')->default(0);
            $table->string('voucher_code', 50)->nullable();
            $table->unsignedInteger('discount_amount')->default(0);
            $table->unsignedInteger('subtotal');
            $table->unsignedInteger('total');
            $table->string('status', 30)->default('menunggu_pembayaran');
            $table->string('payment_status', 20)->default('unpaid');
            $table->string('snap_token')->nullable();
            $table->text('internal_note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};

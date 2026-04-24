<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('laundry_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();

            $table->string('customer_name', 120);
            $table->string('phone', 30)->nullable();

            $table->decimal('weight_kg', 10, 2);
            $table->unsignedInteger('price_per_kg')->default(7000);
            $table->unsignedInteger('total_price')->default(0);

            $table->enum('status', ['baru','proses','selesai','diambil'])->default('baru');
            $table->text('notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laundry_orders');
    }
};
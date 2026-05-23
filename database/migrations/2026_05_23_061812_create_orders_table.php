<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();

            $table->foreignId('customer_id')->nullable()->constrained('customers')->nullOnDelete();

            $table->foreignId('operator_id')->nullable()->constrained('operators')->nullOnDelete();

            $table->foreignId('driver_id')->nullable()->constrained('drivers')->nullOnDelete();

            $table->foreignId('phone_id')->nullable()->constrained('phones')->nullOnDelete();

            $table->unsignedInteger('jumlah')->default(1);

            $table->unsignedBigInteger('harga')->default(0);

            $table->unsignedBigInteger('subtotal')->default(0);

            $table->unsignedBigInteger('diskon')->default(0);

            $table->unsignedBigInteger('total_harga')->default(0);

            $table->string('status')->default('pending');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};

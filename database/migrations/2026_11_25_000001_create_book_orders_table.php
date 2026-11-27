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
        Schema::create('book_orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_reference')->unique()->index();
            $table->string('book_slug')->index();
            $table->string('book_title');
            $table->string('customer_name');
            $table->string('customer_email')->index();
            $table->string('phone_number');
            $table->string('whatsapp_number')->nullable();
            $table->text('shipping_address');
            $table->string('city')->nullable();
            $table->string('country');
            $table->unsignedInteger('quantity')->default(1);
            $table->string('currency')->default('ETB');
            $table->string('total_price')->default('ETB 18,500');
            $table->string('payment_method')->default('cbe_birr');
            $table->string('transaction_reference')->nullable();
            $table->string('receipt_path')->nullable();
            $table->string('status')->default('Pending Verification')->index();
            $table->text('admin_notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('book_orders');
    }
};

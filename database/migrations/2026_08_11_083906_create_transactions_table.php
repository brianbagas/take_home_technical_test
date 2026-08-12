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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table-> string('transaction_id')->unique()->required();
            $table->string('merchant_order_id')->unique();
            $table->string('customer_name')->required();
            $table->string('customer_email')->validate('email')->required();
            $table->decimal('amount', 10, 2);
            $table->string('currency');
            $table->string('callback_url');
            $table->string('return_url');
            $table->enum('status', ['PENDING', 'PAID', 'FAILED'])->default('PENDING');
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};

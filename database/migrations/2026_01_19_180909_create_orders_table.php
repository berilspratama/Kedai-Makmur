<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_code')->unique();
            $table->integer('table_number')->nullable();
            $table->enum('order_type', ['dinein', 'takeaway']);
            $table->integer('queue_number');
            $table->decimal('total_price', 10, 2)->default(0);
            $table->enum('status', [
                'pending_payment',
                'process',
                'done',
                'expired'
            ])->default('pending_payment');
            $table->timestamp('paid_at')->nullable();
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

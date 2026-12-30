<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ticket_passes', function (Blueprint $table) {
            $table->id();

            // Relasi ke item pesanan
            $table->foreignId('order_item_id')
                ->constrained('order_items')
                ->cascadeOnDelete();

            // Token unik untuk QR Code
            $table->string('token', 64)->unique();

            // Status tiket
            $table->string('status', 20)->default('valid');

            // Waktu tiket digunakan
            $table->timestamp('used_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ticket_passes');
    }
};

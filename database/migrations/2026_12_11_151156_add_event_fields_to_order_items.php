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
        Schema::table('order_items', function (Blueprint $table) {
            // ref_hotel_kode jadi nullable (untuk event)
            $table->string('ref_hotel_kode', 16)->nullable()->change();

            // mitra_id jadi nullable (untuk event yang tanpa mitra)
            $table->foreignId('mitra_id')->nullable()->change();

            // relasi ke ticket event (kalau jenis = 'event_ticket')
            $table->foreignId('ticket_id')->nullable()->after('mitra_id')
                ->constrained('tickets')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            //
        });
    }
};

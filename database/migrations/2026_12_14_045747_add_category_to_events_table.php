<?php

/**
 * Dibuat oleh: Ahmad Afandi (2024503001)
 * Fitur: A3 Jenis Tiket (kategori: event, pesawat, kereta_api, bus)
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->string('category', 30)->default('event')->after('status')->index();
            $table->string('origin', 100)->nullable()->after('category');
            $table->string('destination', 100)->nullable()->after('origin');
        });
    }

    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
            $table->dropIndex(['category']);
            $table->dropColumn(['category', 'origin', 'destination']);
        });
    }
};

<?php

/**
 * Dibuat oleh: Ahmad Afandi (2024503001)
 * Fitur: A3 Tiket (termasuk tabel events dari A2)
 */

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->dateTime('date');
            $table->string('venue', 150);
            $table->text('description')->nullable();
            $table->string('banner')->nullable();
            $table->enum('status', ['draft', 'published', 'sold_out', 'closed'])->default('draft');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};

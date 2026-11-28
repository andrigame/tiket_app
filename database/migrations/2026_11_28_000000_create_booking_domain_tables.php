<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('no_hp', 20)->nullable()->after('password');
            $table->string('no_rekening_bank', 12)->nullable()->after('no_hp');
        });

        Schema::create('mitras', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 20)->unique();
            $table->enum('jenis', ['hotel', 'bank']);
            $table->string('base_url', 255);
            $table->string('api_key', 255);
            $table->enum('status', ['aktif', 'nonaktif']);
        });

        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('kode_order', 12)->unique();
            $table->foreignId('pengguna_id')->constrained('users');
            $table->decimal('total', 15, 2);
            $table->enum('status', [
                'dibuat',
                'menunggu_bayar',
                'dibayar',
                'dikonfirmasi',
                'gagal',
                'dibatalkan',
            ]);
            $table->dateTime('batas_bayar');
            $table->dateTime('dibuat_pada')->useCurrent();
        });

        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders');
            $table->foreignId('mitra_id')->constrained('mitras');
            $table->string('jenis', 30);
            $table->string('nama_item', 150);
            $table->string('ref_hotel_kode', 8);
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->unsignedInteger('jumlah_tamu');
            $table->decimal('harga', 15, 2);
            $table->enum('status', ['ditahan', 'dikonfirmasi', 'dibatalkan']);
        });

        Schema::create('pembayarans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained('orders');
            $table->string('rekening_sumber', 12);
            $table->string('rekening_tujuan', 12);
            $table->decimal('jumlah', 15, 2);
            $table->string('ref_bank_kode', 16)->nullable();
            $table->enum('status', ['menunggu', 'lunas', 'gagal', 'refund']);
            $table->dateTime('waktu_bayar')->nullable();
        });

        Schema::create('integrasi_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->nullable()->constrained('orders')->nullOnDelete();
            $table->foreignId('mitra_id')->constrained('mitras');
            $table->string('endpoint', 150);
            $table->string('idempotency_key', 64)->unique();
            $table->text('request_body');
            $table->unsignedSmallInteger('response_status');
            $table->text('response_body');
            $table->dateTime('waktu')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('integrasi_logs');
        Schema::dropIfExists('pembayarans');
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('mitras');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['no_hp', 'no_rekening_bank']);
        });
    }
};

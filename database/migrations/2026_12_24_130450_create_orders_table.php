// database/migrations/xxxx_create_orders_table.php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('kode_transaksi', 50)->unique();
            $table->foreignId('pelanggan_id')->constrained('pelanggan')->cascadeOnDelete();
            $table->integer('subtotal')->default(0);
            $table->integer('diskon')->default(0);
            $table->integer('total')->default(0);
            $table->string('status_cucian', 30)->default('antre'); // antre, proses, selesai, diambil
            $table->string('status_bayar', 30)->default('belum_lunas'); // belum_lunas, lunas
            $table->timestamp('tanggal_masuk')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
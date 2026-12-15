
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesanan', function (Blueprint $table) {
            $table->increments('id_pesanan');
            $table->unsignedInteger('id_user');
            $table->dateTime('tanggal_pesanan')->useCurrent();
            $table->decimal('total_harga', 12, 2);
            $table->text('alamat_pengiriman');
            $table->string('metode_pembayaran', 50)->nullable();
            $table->string('status', 30)->default('menunggu');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesanan');
    }
};

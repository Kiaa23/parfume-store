
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_keranjang', function (Blueprint $table) {
            $table->increments('id_detail_keranjang');
            $table->unsignedInteger('id_keranjang');
            $table->unsignedInteger('id_produk');
            $table->integer('jumlah')->default(1);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_keranjang');
    }
};

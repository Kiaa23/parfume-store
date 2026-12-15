
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('keranjang', function (Blueprint $table) {
            $table->increments('id_keranjang');
            $table->unsignedInteger('id_user');
            $table->dateTime('tanggal_keranjang')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('keranjang');
    }
};

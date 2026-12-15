
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('review', function (Blueprint $table) {
            $table->increments('id_review');
            $table->unsignedInteger('id_user');
            $table->unsignedInteger('id_produk');
            $table->integer('rating');
            $table->text('komentar')->nullable();
            $table->dateTime('tanggal_review')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('review');
    }
};

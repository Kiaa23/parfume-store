
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('users', 'id')) {
            Schema::table('users', function (Blueprint $table) {
                $table->renameColumn('id', 'id_user');
            });
        }

        if (Schema::hasColumn('users', 'name')) {
            Schema::table('users', function (Blueprint $table) {
                $table->renameColumn('name', 'nama_user');
            });
        }

        if (Schema::hasColumn('users', 'email')) {
            Schema::table('users', function (Blueprint $table) {
                $table->renameColumn('email', 'email_user');
            });
        }

        if (!Schema::hasColumn('users', 'telepon')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('telepon', 20)->nullable();
            });
        }

        if (!Schema::hasColumn('users', 'alamat')) {
            Schema::table('users', function (Blueprint $table) {
                $table->text('alamat')->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('users', 'alamat')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('alamat');
            });
        }

        if (Schema::hasColumn('users', 'telepon')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('telepon');
            });
        }

        if (Schema::hasColumn('users', 'email_user')) {
            Schema::table('users', function (Blueprint $table) {
                $table->renameColumn('email_user', 'email');
            });
        }

        if (Schema::hasColumn('users', 'nama_user')) {
            Schema::table('users', function (Blueprint $table) {
                $table->renameColumn('nama_user', 'name');
            });
        }

        if (Schema::hasColumn('users', 'id_user')) {
            Schema::table('users', function (Blueprint $table) {
                $table->renameColumn('id_user', 'id');
            });
        }
    }
};

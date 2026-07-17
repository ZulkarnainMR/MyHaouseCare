<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('pengguna', function (Blueprint $table) {
            // Tambah columns yang mungkin belum ada
            if (!Schema::hasColumn('pengguna', 'no_tel')) {
                $table->string('no_tel')->nullable()->after('email');
            }
            if (!Schema::hasColumn('pengguna', 'alamat')) {
                $table->text('alamat')->nullable()->after('no_tel');
            }
            if (!Schema::hasColumn('pengguna', 'userlevel')) {
                $table->enum('userlevel', ['admin', 'user'])->default('user')->after('password');
            }
            if (!Schema::hasColumn('pengguna', 'created_at')) {
                $table->timestamps();
            }
        });
    }

    public function down()
    {
        Schema::table('pengguna', function (Blueprint $table) {
            // Optional: drop columns if needed
        });
    }
};
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddQrTokenToTablesTable extends Migration
{
    public function up()
    {
        Schema::table('tables', function (Blueprint $table) {
            // Cek apakah kolom sudah ada, jika belum tambahkan
            if (!Schema::hasColumn('tables', 'qr_token')) {
                $table->string('qr_token')->unique()->nullable()->after('kapasitas');
            }
            if (!Schema::hasColumn('tables', 'status')) {
                $table->enum('status', ['available', 'occupied'])->default('available')->after('qr_token');
            }
        });
    }

    public function down()
    {
        Schema::table('tables', function (Blueprint $table) {
            $table->dropColumn(['qr_token', 'status']);
        });
    }
}
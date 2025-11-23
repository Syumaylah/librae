<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('peminjaman', function (Blueprint $table) {
            $table->integer('durasi_hari')->nullable()->after('status');
            $table->date('tanggal_pinjam')->nullable()->after('durasi_hari');
            $table->date('tanggal_kembali')->nullable()->after('tanggal_pinjam');
        });

        Schema::table('buku', function (Blueprint $table) {
            $table->string('File_PDF')->nullable()->after('Cover');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_petugas')->default(false)->after('password');
        });
    }

    public function down(): void
    {
        Schema::table('peminjaman', function (Blueprint $table) {
            $table->dropColumn(['durasi_hari', 'tanggal_pinjam', 'tanggal_kembali']);
        });

        Schema::table('buku', function (Blueprint $table) {
            $table->dropColumn('File_PDF');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('is_petugas');
        });
    }
};
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->string('username')->nullable()->unique()->after('name');
        });
        Schema::create('pakets', function (Blueprint $t) {
            $t->id();
            $t->enum('kategori', ['komplit', 'dry_clean', 'satuan']);
            $t->string('nama');
            $t->enum('satuan', ['kg', 'pcs']);
            $t->unsignedInteger('tarif');
            $t->string('waktu')->default('3 Hari');
            $t->unsignedInteger('minimum')->default(1);
            $t->timestamps();
        });
        Schema::create('orders', function (Blueprint $t) {
            $t->id();
            $t->string('pelanggan');
            $t->foreignId('paket_id')->constrained('pakets');
            $t->unsignedInteger('jumlah');
            $t->unsignedInteger('total');
            $t->enum('status', ['Pending', 'Sukses'])->default('Pending');
            $t->date('tanggal');
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
        Schema::dropIfExists('pakets');
        Schema::table('users', function (Blueprint $t) {
            $t->dropUnique(['username']);
            $t->dropColumn('username');
        });
    }
};

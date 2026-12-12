<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Diskon pelanggan terbaik (hasil SAW bulan lalu) dicatat di setiap order.
    // total = harga paket x jumlah - diskon_nominal
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $t) {
            $t->unsignedTinyInteger('diskon_persen')->default(0)->after('total');
            $t->unsignedInteger('diskon_nominal')->default(0)->after('diskon_persen');
            $t->unsignedTinyInteger('diskon_peringkat')->nullable()->after('diskon_nominal');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $t) {
            $t->dropColumn(['diskon_persen', 'diskon_nominal', 'diskon_peringkat']);
        });
    }
};

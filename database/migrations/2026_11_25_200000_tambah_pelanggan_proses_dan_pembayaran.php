<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pelanggans', function (Blueprint $t) {
            $t->id();
            $t->string('nama', 60);
            $t->string('telepon', 15)->nullable()->unique();
            $t->string('alamat', 150)->nullable();
            $t->timestamps();
        });

        Schema::table('orders', function (Blueprint $t) {
            $t->foreignId('pelanggan_id')->nullable()->after('id')->constrained('pelanggans')->nullOnDelete();
            $t->enum('proses', ['Diterima', 'Dicuci', 'Selesai', 'Diambil'])->default('Diterima')->after('status');
            $t->unsignedInteger('nominal_bayar')->nullable()->after('proses');
            $t->timestamp('dibayar_at')->nullable()->after('nominal_bayar');
        });

        // Data lama: buat data pelanggan dari nama yang sudah ada.
        // Nama yang sama (tanpa beda huruf besar/kecil dan spasi) dijadikan satu pelanggan.
        $peta = [];
        foreach (DB::table('orders')->orderBy('id')->get(['id', 'pelanggan']) as $o) {
            $nama = trim(preg_replace('/\s+/', ' ', $o->pelanggan));
            $kunci = mb_strtolower($nama);
            if (!isset($peta[$kunci])) {
                $peta[$kunci] = DB::table('pelanggans')->insertGetId([
                    'nama' => $nama, 'created_at' => now(), 'updated_at' => now(),
                ]);
            }
            DB::table('orders')->where('id', $o->id)->update(['pelanggan_id' => $peta[$kunci]]);
        }

        // Order lama yang sudah lunas dianggap sudah diambil
        DB::table('orders')->where('status', 'Sukses')->update(['proses' => 'Diambil']);
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $t) {
            $t->dropConstrainedForeignId('pelanggan_id');
            $t->dropColumn(['proses', 'nominal_bayar', 'dibayar_at']);
        });
        Schema::dropIfExists('pelanggans');
    }
};

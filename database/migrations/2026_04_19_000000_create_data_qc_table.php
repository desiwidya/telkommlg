<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('data_qc', function (Blueprint $table) {
            $table->id();
            $table->string('no')->nullable();
            $table->string('thn')->nullable();
            $table->string('bln')->nullable();
            $table->date('tanggal')->nullable();
            $table->string('waspang')->nullable();
            $table->string('nama_aswas')->nullable();
            $table->string('sto')->nullable();
            $table->string('sc')->nullable();
            $table->string('inet')->nullable();
            $table->string('telpn')->nullable();
            $table->string('nama_plgn')->nullable();
            $table->longText('alamat_plgn')->nullable();
            $table->string('odp_wo')->nullable();
            $table->string('odp_real')->nullable();
            $table->string('port_odp')->nullable();
            $table->string('dc')->nullable();
            $table->string('redaman')->nullable();
            $table->string('or_code')->nullable();
            $table->string('tag_plgn')->nullable();
            $table->string('crew')->nullable();
            $table->string('mitra_teknisi')->nullable();
            $table->string('nama_teknisi')->nullable();
            $table->string('thn_kabel')->nullable();
            $table->string('panjang')->nullable();
            $table->string('qr_code')->nullable();
            $table->string('odp_cek')->nullable();
            $table->string('claim_odp')->nullable();
            $table->string('lamp_hook')->nullable();
            $table->string('claim_rm')->nullable();
            $table->string('bentangan_rapi')->nullable();
            $table->string('ikr_rapi')->nullable();
            $table->string('patchcore')->nullable();
            $table->string('roset')->nullable();
            $table->string('otp')->nullable();
            $table->string('door_kabel')->nullable();
            $table->longText('kesimpulan')->nullable();
            $table->string('status')->default('not');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('data_qc');
    }
};

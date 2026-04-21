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
        Schema::create('qc_foto', function (Blueprint $table) {
            $table->id();
            $table->foreignId('data_qc_id')->nullable()->constrained('data_qc')->onDelete('cascade');
            $table->string('jenis_foto')->nullable();
            $table->longText('ket_foto')->nullable();
            $table->string('nama_file')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('qc_foto');
    }
};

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
        Schema::create('tb_outlet', function (Blueprint $table) {
            $table->id('id_outlet');
            $table->string('nama_outlet', 100);
            $table->text('alamat_outlet');
            $table->string('no_tlp', 15);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_outlet');
    }
};

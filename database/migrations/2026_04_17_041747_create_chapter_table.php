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
        Schema::create('chapter', function (Blueprint $table) {
    $table->id('id_chapter');
    $table->unsignedBigInteger('id_komik');
    $table->string('judul_chapter')->nullable();
    $table->integer('nomor_chapter')->nullable();
    $table->date('tanggal_rilis')->nullable();

    $table->foreign('id_komik')->references('id_komik')->on('komik')
        ->onDelete('cascade')->onUpdate('cascade');
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('chapter');
    }
};

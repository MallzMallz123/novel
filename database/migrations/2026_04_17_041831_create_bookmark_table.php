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
        Schema::create('bookmark', function (Blueprint $table) {
    $table->id('id_bookmark');
    $table->unsignedBigInteger('id_user');
    $table->unsignedBigInteger('id_komik');
    $table->date('tgl_bookmark')->nullable();

    $table->foreign('id_user')->references('id_user')->on('users')
        ->onDelete('cascade')->onUpdate('cascade');

    $table->foreign('id_komik')->references('id_komik')->on('komik')
        ->onDelete('cascade')->onUpdate('cascade');

    $table->unique(['id_user', 'id_komik']); // biar gak dobel bookmark
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookmark');
    }
};

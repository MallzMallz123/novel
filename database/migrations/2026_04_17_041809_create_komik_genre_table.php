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
        Schema::create('komik_genre', function (Blueprint $table) {
        $table->unsignedBigInteger('id_komik');
        $table->unsignedBigInteger('id_genre');

        $table->primary(['id_komik', 'id_genre']);

        $table->foreign('id_komik')->references('id_komik')->on('komik')
            ->onDelete('cascade')->onUpdate('cascade');

        $table->foreign('id_genre')->references('id_genre')->on('genre')
            ->onDelete('cascade')->onUpdate('cascade');
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('komik_genre');
    }
};

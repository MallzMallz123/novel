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
       Schema::create('profil', function (Blueprint $table) {
            $table->id('id_profil');
            $table->unsignedBigInteger('id_user')->unique();
            $table->string('foto')->nullable();
            $table->text('bio')->nullable();
            $table->date('tgl_update')->nullable();

            $table->foreign('id_user')->references('id_user')->on('users')
                ->onDelete('cascade')->onUpdate('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profil');
    }
};

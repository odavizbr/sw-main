<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::create('impressoras', function (Blueprint $table) {
        $table->id(); // INT
        $table->string('marca', 50);
        $table->string('tipo', 30);
        $table->boolean('multi'); // BIT
        $table->dateTime('datacad');
        $table->string('foto', 30)->nullable(); // caminho da imagem
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('impressoras');
    }
};

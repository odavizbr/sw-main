<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('impressoras', function (Blueprint $table) {
            // decimal(10,2) aceita valores até 99999999.99
            $table->decimal('price', 10, 2)->default(0)->after('descricao'); // ajuste 'after' conforme coluna existente
        });
    }

    public function down(): void
    {
        Schema::table('impressoras', function (Blueprint $table) {
            $table->dropColumn('price');
        });
    }
};

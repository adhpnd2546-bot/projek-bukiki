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
        Schema::table('anamnesa', function (Blueprint $table) {
            $table->string('poli')->nullable()->after('status_hamil')->comment('Poli tujuan: KIA, KB, MTBS');
        });
    }

    public function down(): void
    {
        Schema::table('anamnesa', function (Blueprint $table) {
            $table->dropColumn('poli');
        });
    }
};

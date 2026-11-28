<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ambalans', function (Blueprint $table) {
            $table->string('gudep')->nullable()->after('kode');
            $table->string('pangkalan')->nullable()->after('gudep');
        });
    }

    public function down(): void
    {
        Schema::table('ambalans', function (Blueprint $table) {
            $table->dropColumn(['gudep', 'pangkalan']);
        });
    }
};

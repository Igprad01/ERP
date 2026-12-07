<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('table_category', function (Blueprint $table) {
            $table->string('tipe')->nullable()->after('nama');
        });
    }

    public function down(): void
    {
        Schema::table('table_category', function (Blueprint $table) {
            $table->dropColumn('tipe');
        });
    }
};

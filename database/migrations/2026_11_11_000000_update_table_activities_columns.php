<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('table_activities', function (Blueprint $table) {
            $table->time('waktu')->change();
            $table->string('status')->default('Belum')->after('prioritas');
            $table->text('catatan')->nullable()->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('table_activities', function (Blueprint $table) {
            $table->dropColumn(['status', 'catatan']);
            $table->date('waktu')->change();
        });
    }
};

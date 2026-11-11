<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('table_activities', function (Blueprint $table) {
            $table->date('tanggal')->nullable()->after('trip_id');
        });
    }

    public function down(): void
    {
        Schema::table('table_activities', function (Blueprint $table) {
            $table->dropColumn('tanggal');
        });
    }
};

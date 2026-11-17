<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('finansials', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->after('transaksi_type')->constrained('users')->nullOnDelete();
        });

        Schema::table('finansials', function (Blueprint $table) {
            $table->dropConstrainedForeignId('account_id');
            $table->dropConstrainedForeignId('account_to_id');
        });
    }

    public function down(): void
    {
        Schema::table('finansials', function (Blueprint $table) {
            $table->foreignId('account_id')->nullable()->constrained('table_account')->nullOnDelete();
            $table->foreignId('account_to_id')->nullable()->constrained('table_account')->nullOnDelete();
        });

        Schema::table('finansials', function (Blueprint $table) {
            $table->dropConstrainedForeignId('user_id');
        });
    }
};

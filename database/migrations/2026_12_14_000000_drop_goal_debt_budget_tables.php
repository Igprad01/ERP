<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('finansials', function ($table) {
            $table->dropConstrainedForeignId('goal_id');
            $table->dropConstrainedForeignId('debt_id');
        });

        Schema::dropIfExists('table_goal');
        Schema::dropIfExists('table_debt');
        Schema::dropIfExists('table_budget');
    }

    public function down(): void
    {
        Schema::create('table_goal', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->decimal('target_amount', 15, 2);
            $table->decimal('current_amount', 15, 2)->default(0);
            $table->date('tanggal_target')->nullable();
            $table->string('status')->default('active');
            $table->text('catatan')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('table_debt', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('type');
            $table->decimal('total_amount', 15, 2);
            $table->decimal('sisa_amount', 15, 2);
            $table->date('tanggal');
            $table->date('jatuh_tempo')->nullable();
            $table->string('status')->default('active');
            $table->foreignId('akun_id')->nullable()->constrained('table_account')->nullOnDelete();
            $table->text('catatan')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('table_budget', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained('table_category')->nullOnDelete();
            $table->foreignId('account_id')->nullable()->constrained('table_account')->nullOnDelete();
            $table->string('periode');
            $table->decimal('amount', 15, 2);
            $table->date('tanggal_mulai');
            $table->date('tanggal_akhir')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::table('finansials', function ($table) {
            $table->foreignId('goal_id')->nullable()->constrained('table_goal')->nullOnDelete();
            $table->foreignId('debt_id')->nullable()->constrained('table_debt')->nullOnDelete();
        });
    }
};

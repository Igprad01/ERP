<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_costs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('finansial_id')->constrained('finansials')->cascadeOnDelete();
            $table->foreignId('activity_id')->constrained('table_activities')->cascadeOnDelete();
            $table->decimal('nominal', 15, 2);
            $table->timestamps();
            $table->unique(['finansial_id', 'activity_id']);
        });

        if (Schema::hasColumn('finansials', 'activity_id')) {
            DB::table('activity_costs')->insertUsing(
                ['finansial_id', 'activity_id', 'nominal', 'created_at', 'updated_at'],
                DB::table('finansials')
                    ->selectRaw('id, activity_id, total_cost, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP')
                    ->whereNotNull('activity_id')
                    ->whereNull('deleted_at')
            );
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_costs');
    }
};

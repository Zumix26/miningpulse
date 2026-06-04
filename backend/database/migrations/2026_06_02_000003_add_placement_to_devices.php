<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('devices', function (Blueprint $table) {
            $table->uuid('floor_plan_id')->nullable()->after('building_id');
            $table->decimal('x_coord', 6, 2)->nullable()->after('floor_plan_id');
            $table->decimal('y_coord', 6, 2)->nullable()->after('x_coord');

            $table->foreign('floor_plan_id')->references('id')->on('floor_plans')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('devices', function (Blueprint $table) {
            $table->dropForeign(['floor_plan_id']);
            $table->dropColumn(['floor_plan_id', 'x_coord', 'y_coord']);
        });
    }
};

<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::rename('floor_plans', 'rack_layouts');

        Schema::table('rack_layouts', function (Blueprint $table) {
            $table->renameColumn('building_id', 'facility_id');
        });
    }

    public function down(): void
    {
        Schema::table('rack_layouts', function (Blueprint $table) {
            $table->renameColumn('facility_id', 'building_id');
        });

        Schema::rename('rack_layouts', 'floor_plans');
    }
};

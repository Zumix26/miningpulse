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
            $table->dropForeign(['building_id']);
            $table->dropIndex(['building_id']);
            $table->dropColumn('building_id');
        });
    }

    public function down(): void
    {
        Schema::table('devices', function (Blueprint $table) {
            $table->foreignUuid('building_id')
                ->nullable()
                ->constrained('buildings')
                ->nullOnDelete();
            $table->index('building_id');
        });
    }
};

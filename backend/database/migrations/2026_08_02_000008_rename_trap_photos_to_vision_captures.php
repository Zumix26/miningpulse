<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::rename('trap_photos', 'vision_captures');

        Schema::table('vision_captures', function (Blueprint $table) {
            $table->renameColumn('trap_id', 'vision_node_id');
        });
    }

    public function down(): void
    {
        Schema::table('vision_captures', function (Blueprint $table) {
            $table->renameColumn('vision_node_id', 'trap_id');
        });

        Schema::rename('vision_captures', 'trap_photos');
    }
};

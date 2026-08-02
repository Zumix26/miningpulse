<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::rename('photo_traps', 'vision_nodes');

        Schema::table('vision_nodes', function (Blueprint $table) {
            $table->renameColumn('last_photo_at', 'last_capture_at');
        });
    }

    public function down(): void
    {
        Schema::table('vision_nodes', function (Blueprint $table) {
            $table->renameColumn('last_capture_at', 'last_photo_at');
        });

        Schema::rename('vision_nodes', 'photo_traps');
    }
};

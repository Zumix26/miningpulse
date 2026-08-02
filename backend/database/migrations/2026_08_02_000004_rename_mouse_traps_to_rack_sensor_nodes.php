<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::rename('mouse_traps', 'rack_sensor_nodes');
    }

    public function down(): void
    {
        Schema::rename('rack_sensor_nodes', 'mouse_traps');
    }
};

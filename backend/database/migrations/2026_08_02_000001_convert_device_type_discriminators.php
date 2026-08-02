<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class() extends Migration
{
    public function up(): void
    {
        DB::table('devices')->where('type', 'mouse_trap')->update(['type' => 'rack_sensor_node']);
        DB::table('devices')->where('type', 'photo_trap')->update(['type' => 'vision_node']);
    }

    public function down(): void
    {
        DB::table('devices')->where('type', 'rack_sensor_node')->update(['type' => 'mouse_trap']);
        DB::table('devices')->where('type', 'vision_node')->update(['type' => 'photo_trap']);
    }
};

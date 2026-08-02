<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::rename('trap_events', 'incident_events');

        Schema::table('incident_events', function (Blueprint $table) {
            $table->renameColumn('trap_id', 'sensor_node_id');
        });

        Schema::table('incident_events', function (Blueprint $table) {
            $table->string('type')->default('overheat')->after('sensor_node_id');
            $table->string('confirmation_status')->default('pending')->after('rssi');
            $table->uuid('vision_capture_id')->nullable()->after('confirmation_status');
        });
    }

    public function down(): void
    {
        Schema::table('incident_events', function (Blueprint $table) {
            $table->dropColumn(['type', 'confirmation_status', 'vision_capture_id']);
        });

        Schema::table('incident_events', function (Blueprint $table) {
            $table->renameColumn('sensor_node_id', 'trap_id');
        });

        Schema::rename('incident_events', 'trap_events');
    }
};

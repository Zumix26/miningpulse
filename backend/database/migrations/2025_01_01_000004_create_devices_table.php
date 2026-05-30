<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create('devices', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('hardware_id', 20)->unique();
            $table->string('type');
            $table->string('status');
            $table->foreignUuid('building_id')
                ->nullable()
                ->constrained('buildings')
                ->nullOnDelete();
            $table->timestamp('last_seen_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index('status');
            $table->index('type');
            $table->index('building_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('devices');
    }
};

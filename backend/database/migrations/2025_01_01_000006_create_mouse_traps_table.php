<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::create('mouse_traps', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->foreign('id')
                ->references('id')
                ->on('devices')
                ->cascadeOnDelete();

            $table->string('connection_type');

            $table->foreignUuid('gateway_id')
                ->nullable()
                ->constrained('devices')
                ->nullOnDelete();

            $table->index('gateway_id');
            $table->index('connection_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mouse_traps');
    }
};

<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::table('mouse_traps', function (Blueprint $table) {
            $table->dropForeign(['gateway_id']);
            $table->dropIndex(['gateway_id']);
            $table->dropColumn(['connection_type', 'gateway_id']);
        });

        Schema::table('photo_traps', function (Blueprint $table) {
            $table->dropForeign(['gateway_id']);
            $table->dropColumn(['connection_type', 'gateway_id']);
        });
    }

    public function down(): void
    {
        Schema::table('mouse_traps', function (Blueprint $table) {
            $table->string('connection_type')->default('gateway');
            $table->uuid('gateway_id')->nullable()->index();
            $table->foreign('gateway_id')->references('id')->on('devices')->nullOnDelete();
        });

        Schema::table('photo_traps', function (Blueprint $table) {
            $table->string('connection_type')->default('gateway');
            $table->uuid('gateway_id')->nullable();
            $table->foreign('gateway_id')->references('id')->on('devices')->nullOnDelete();
        });
    }
};

<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::rename('buildings', 'facilities');

        Schema::table('facilities', function (Blueprint $table) {
            $table->renameColumn('branch_id', 'site_id');
        });
    }

    public function down(): void
    {
        Schema::table('facilities', function (Blueprint $table) {
            $table->renameColumn('site_id', 'branch_id');
        });

        Schema::rename('facilities', 'buildings');
    }
};

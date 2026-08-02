<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class() extends Migration
{
    public function up(): void
    {
        Schema::rename('branches', 'sites');
    }

    public function down(): void
    {
        Schema::rename('sites', 'branches');
    }
};

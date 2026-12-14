<?php

use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    // HTTP routes belong in routes/web.php; this legacy migration has no schema work.
    public function up(): void
    {
    }

    public function down(): void
    {
    }
};

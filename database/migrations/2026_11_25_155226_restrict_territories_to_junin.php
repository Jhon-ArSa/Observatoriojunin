<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('territories')->where('province', 'Pasco')->update(['active' => false]);
    }

    public function down(): void
    {
        // Existing records retain their original territory.
    }
};

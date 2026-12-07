<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sources', function (Blueprint $table) {
            $table->boolean('public')->default(false);
        });

        DB::table('sources')->where('type', 'Tesis y repositorios')
            ->where('url', 'like', 'https://repositorio.uncp.edu.pe/items/%')
            ->update(['public' => true]);
    }

    public function down(): void
    {
        Schema::table('sources', function (Blueprint $table) {
            $table->dropColumn('public');
        });
    }
};

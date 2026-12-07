<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('catalog_items', function (Blueprint $t) {
            $t->id();
            $t->string('kind', 20);
            $t->string('name', 150);
            $t->boolean('active')->default(true);
            $t->unique(['kind', 'name']);
        });
        Schema::create('source_catalog', function (Blueprint $t) {
            $t->foreignId('source_id')->constrained();
            $t->foreignId('catalog_item_id')->constrained();
            $t->primary(['source_id', 'catalog_item_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('source_catalog');
        Schema::dropIfExists('catalog_items');
    }
};

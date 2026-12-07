<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('staff_roles', function (Blueprint $t) {
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('role', 20);
            $t->primary(['user_id', 'role']);
        });
        Schema::create('territories', function (Blueprint $t) {
            $t->id();
            $t->string('province', 100);
            $t->string('district', 100);
            $t->unique(['province', 'district']);
            $t->boolean('active')->default(true);
        });
        foreach (json_decode(file_get_contents(database_path('data/territorios.json')), true, 512, JSON_THROW_ON_ERROR) as $province => $districts) {
            foreach ($districts as $district) {
                DB::table('territories')->insert(compact('province', 'district'));
            }
        }
        Schema::create('concerns', function (Blueprint $t) {
            $t->id();
            $t->string('code')->unique();
            $t->json('answers');
            $t->foreignId('territory_id')->constrained('territories');
            $t->string('urgency');
            $t->string('status')->index();
            $t->foreignId('owner_id')->nullable()->constrained('users');
            $t->timestamps();
        });
        Schema::create('consents', function (Blueprint $t) {
            $t->id();
            $t->foreignId('concern_id')->nullable()->unique()->constrained();
            $t->boolean('accepted');
            $t->string('version');
            $t->text('notice');
            $t->timestamp('recorded_at');
        });
        Schema::create('contacts', function (Blueprint $t) {
            $t->foreignId('concern_id')->primary()->constrained();
            $t->text('details');
        });
        Schema::create('sources', function (Blueprint $t) {
            $t->id();
            foreach (['title', 'type', 'author', 'topic', 'territory'] as $col) {
                $t->string($col);
            }$t->date('source_date')->nullable();
            $t->text('url')->nullable();
            $t->string('file')->nullable();
            $t->text('summary');
            $t->boolean('active');
            $t->timestamp('reviewed_at')->nullable();
            $t->timestamps();
        });
        Schema::create('reports', function (Blueprint $t) {
            $t->id();
            $t->foreignId('concern_id')->constrained();
            $t->unsignedInteger('version');
            $t->unique(['concern_id', 'version']);
            $t->string('stage');
            $t->string('engine');
            $t->longText('body');
            $t->json('references');
            $t->foreignId('user_id')->nullable()->constrained();
            $t->timestamp('created_at');
        });
        Schema::create('report_sources', function (Blueprint $t) {
            $t->foreignId('report_id')->constrained();
            $t->foreignId('source_id')->constrained();
            $t->primary(['report_id', 'source_id']);
        });
        Schema::create('case_events', function (Blueprint $t) {
            $t->id();
            $t->foreignId('concern_id')->constrained();
            $t->foreignId('user_id')->nullable()->constrained();
            $t->text('note');
            $t->timestamp('created_at');
        });
        Schema::create('deliveries', function (Blueprint $t) {
            $t->id();
            $t->foreignId('report_id')->constrained();
            $t->string('recipient');
            $t->string('medium');
            $t->date('delivered_at');
            $t->foreignId('user_id')->constrained();
        });
    }

    public function down(): void
    {
        foreach (['deliveries', 'case_events', 'report_sources', 'reports', 'sources', 'contacts', 'consents', 'concerns', 'territories', 'staff_roles'] as $name) {
            Schema::dropIfExists($name);
        }
    }
};

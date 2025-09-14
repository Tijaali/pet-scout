<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('found_reports', function (Blueprint $t) {
           $t->uuid('id')->primary()->default(DB::raw('(UUID())'));
            $t->string('firebase_uid')->nullable()->index();

            // attributes
            $t->string('species', 10);
            $t->string('breed', 120)->nullable();
            $t->json('colors')->nullable();
            $t->string('sex', 10)->default('unknown');
            $t->boolean('collar')->default(false);
            $t->text('markings')->nullable();
            $t->text('notes')->nullable();

            // when & where
            $t->timestamp('found_time')->nullable();
            $t->decimal('lat', 10, 7)->nullable();   // e.g. 24.8607350
            $t->decimal('lng', 10, 7)->nullable();
            $t->char('geohash_5', 9)->nullable();

            // media
            $t->string('cover_image_url');

            $t->string('status', 12)->default('open');
            $t->timestamps();

            // indexes
            $t->index(['species', 'status']);
            $t->index('geohash_5');
        });


        DB::statement("ALTER TABLE found_reports ADD CONSTRAINT chk_species CHECK (species IN ('cat','dog','other'))");
        DB::statement("ALTER TABLE found_reports ADD CONSTRAINT chk_sex CHECK (sex IN ('male','female','unknown'))");
        DB::statement("ALTER TABLE found_reports ADD CONSTRAINT chk_status CHECK (status IN ('open','claimed','archived'))");
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('found_reports');
    }
};

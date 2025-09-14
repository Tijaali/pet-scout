<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('report_photos', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->uuid('found_report_id');
            $table->string('url');
            $table->string('variant', 16)->default('original');
            $table->unsignedSmallInteger('position')->default(0);
            $table->unsignedInteger('width')->nullable();
            $table->unsignedInteger('height')->nullable();
            $table->char('hash', 32)->nullable();
            $table->timestamps();

            $table->foreign('found_report_id')->references('id')->on('found_reports')->cascadeOnDelete();
            $table->index(['found_report_id', 'position']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('report_photos');
    }
};

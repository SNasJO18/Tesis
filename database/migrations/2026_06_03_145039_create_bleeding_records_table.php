<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bleeding_records', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('plaque_control_id');
            $table->string('tooth_number');
            $table->boolean('mesial')->default(false);
            $table->boolean('distal')->default(false);
            $table->boolean('vestibular')->default(false);
            $table->boolean('lingual_palatal')->default(false);
            $table->boolean('is_bleeding')->default(true);
            $table->foreign('plaque_control_id')->references('id')->on('plaque_controls')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bleeding_records');
    }
};

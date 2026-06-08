<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('evolutions', function (Blueprint $table) {
            $table->id();
            $table->text('evolution_text');
            $table->json('teeth_status')->nullable();
            $table->text('observations')->nullable();
            $table->unsignedBigInteger('dental_surgery_id');
            
            $table->foreign('dental_surgery_id')
                  ->references('id')
                  ->on('dental_surgeries')
                  ->onDelete('cascade');
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evolutions');
    }
};
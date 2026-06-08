<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('periodontal_measurements', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('periodontogram_id');
            $table->string('tooth_number');
            $table->decimal('ps', 5, 2)->nullable();
            $table->decimal('mg', 5, 2)->nullable();
            $table->decimal('nic', 5, 2)->nullable();
            $table->decimal('ea', 5, 2)->nullable();
            $table->foreign('periodontogram_id')->references('id')->on('periodontograms')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('periodontal_measurements');
    }
};

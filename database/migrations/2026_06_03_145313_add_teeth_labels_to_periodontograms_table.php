<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('periodontograms', function (Blueprint $table) {
            $table->json('teeth_labels')->nullable()->after('observations');
        });
    }

    public function down(): void
    {
        Schema::table('periodontograms', function (Blueprint $table) {
            $table->dropColumn('teeth_labels');
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('periodontal_measurements', function (Blueprint $table) {
            $table->tinyInteger('implant_type')->nullable()->after('ea');
            $table->boolean('abscess')->default(false)->after('implant_type');
            $table->boolean('fistula')->default(false)->after('abscess');
        });
    }

    public function down(): void
    {
        Schema::table('periodontal_measurements', function (Blueprint $table) {
            $table->dropColumn(['implant_type', 'abscess', 'fistula']);
        });
    }
};

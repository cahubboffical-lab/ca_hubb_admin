<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('car_inspection_reports', function (Blueprint $table) {
            $table->json('body_map')->nullable()->after('issues_summary');
        });
    }

    public function down(): void
    {
        Schema::table('car_inspection_reports', function (Blueprint $table) {
            $table->dropColumn('body_map');
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('payment_transactions', function (Blueprint $table) {
            if (! Schema::hasColumn('payment_transactions', 'car_inspection_request_id')) {
                $table->unsignedBigInteger('car_inspection_request_id')
                    ->nullable()
                    ->after('package_id')
                    ->index();
            }
        });
    }

    public function down(): void
    {
        Schema::table('payment_transactions', function (Blueprint $table) {
            if (Schema::hasColumn('payment_transactions', 'car_inspection_request_id')) {
                $table->dropColumn('car_inspection_request_id');
            }
        });
    }
};

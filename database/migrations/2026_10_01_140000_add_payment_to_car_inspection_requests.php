<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('car_inspection_requests', function (Blueprint $table) {
            if (! Schema::hasColumn('car_inspection_requests', 'service_charge')) {
                $table->decimal('service_charge', 10, 2)->nullable()->after('service_package_id');
            }

            if (! Schema::hasColumn('car_inspection_requests', 'payment_method')) {
                $table->string('payment_method', 30)->nullable()->after('service_charge');
            }

            if (! Schema::hasColumn('car_inspection_requests', 'payment_reference')) {
                $table->string('payment_reference', 150)->nullable()->after('payment_method');
            }

            if (! Schema::hasColumn('car_inspection_requests', 'payment_status')) {
                $table->string('payment_status', 30)
                    ->default('pending_verification')
                    ->after('payment_reference');
            }
        });
    }

    public function down(): void
    {
        Schema::table('car_inspection_requests', function (Blueprint $table) {
            $columns = [
                'service_charge',
                'payment_method',
                'payment_reference',
                'payment_status',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('car_inspection_requests', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};

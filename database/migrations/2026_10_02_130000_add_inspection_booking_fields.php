<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('car_inspection_requests', function (Blueprint $table) {
            if (! Schema::hasColumn('car_inspection_requests', 'inspection_location_type')) {
                $table->string('inspection_location_type', 30)
                    ->default('customer_location')
                    ->after('car_condition');
            }

            if (! Schema::hasColumn('car_inspection_requests', 'payment_mobile')) {
                $table->string('payment_mobile', 20)
                    ->nullable()
                    ->after('payment_method');
            }
        });

        if (! Schema::hasTable('car_inspection_price_rules')) {
            Schema::create('car_inspection_price_rules', function (Blueprint $table) {
                $table->id();
                $table->foreignId('car_model_id')
                    ->constrained('car_models')
                    ->cascadeOnDelete();

                $table->foreignId('service_package_id')
                    ->nullable()
                    ->constrained('service_packages')
                    ->cascadeOnDelete();

                $table->decimal('price', 10, 2);
                $table->boolean('is_active')->default(true);
                $table->timestamps();

                $table->unique(
                    ['car_model_id', 'service_package_id'],
                    'inspection_model_package_price_unique'
                );
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('car_inspection_price_rules');

        Schema::table('car_inspection_requests', function (Blueprint $table) {
            foreach (['inspection_location_type', 'payment_mobile'] as $column) {
                if (Schema::hasColumn('car_inspection_requests', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};

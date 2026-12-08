<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('car_inspection_reports', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('car_inspection_request_id')
                ->nullable()
                ->index();

            $table->unsignedBigInteger('user_id')
                ->nullable()
                ->index();

            $table->string('verification_token', 64)
                ->unique();

            $table->string('status')
                ->default('draft')
                ->index();

            $table->string('vehicle_make')->nullable();
            $table->string('vehicle_model')->nullable();
            $table->string('vehicle_variant')->nullable();

            $table->string('registration_number')->nullable();
            $table->string('chassis_number')->nullable();
            $table->string('engine_number')->nullable();

            $table->unsignedInteger('model_year')->nullable();
            $table->unsignedInteger('mileage')->nullable();

            $table->string('fuel_type')->nullable();
            $table->string('transmission')->nullable();
            $table->string('color')->nullable();
            $table->string('registered_city')->nullable();
            $table->string('inspection_city')->nullable();

            $table->decimal('overall_score', 4, 1)
                ->nullable();

            $table->json('category_scores')
                ->nullable();

            $table->json('checklist')
                ->nullable();

            $table->json('issues_summary')
                ->nullable();

            $table->json('images')
                ->nullable();

            $table->text('inspector_notes')
                ->nullable();

            $table->string('inspector_name')
                ->nullable();

            $table->timestamp('inspected_at')
                ->nullable();

            $table->timestamp('published_at')
                ->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('car_inspection_reports');
    }
};

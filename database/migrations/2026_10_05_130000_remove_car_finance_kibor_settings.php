<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('car_finance_settings');
    }

    public function down(): void
    {
        if (! Schema::hasTable('car_finance_settings')) {
            Schema::create('car_finance_settings', function (Blueprint $table) {
                $table->id();
                $table->decimal('kibor_6_month', 7, 4)->nullable();
                $table->decimal('kibor_12_month', 7, 4)->nullable();
                $table->date('effective_date')->nullable();
                $table->string('source_name')->nullable();
                $table->text('source_url')->nullable();
                $table->timestamps();
            });
        }
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('car_views', function (Blueprint $table) {
            $table->dropForeign(['car_model_id']);
            $table->unsignedBigInteger('car_model_id')->nullable()->change();
            $table->foreign('car_model_id')->references('id')->on('car_models')->nullOnDelete();
        });
    }

    /** The column stays nullable: bookings of deleted models hold null. */
    public function down(): void
    {
        Schema::table('car_views', function (Blueprint $table) {
            $table->dropForeign(['car_model_id']);
            $table->foreign('car_model_id')->references('id')->on('car_models');
        });
    }
};

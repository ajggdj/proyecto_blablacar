<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('trips', function (Blueprint $table) {
             $table->double('origin_lat')->nullable();
            $table->double('origin_lng')->nullable();

            $table->double('destination_lat')->nullable();
            $table->double('destination_lng')->nullable();

            $table->text('route_polyline')->nullable(); // ruta completa
            $table->integer('distance')->nullable();
            $table->integer('duration')->nullable();
            $table->integer('route_index')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('trips', function (Blueprint $table) {
            $table->dropColumn([
                'origin_lat',
                'origin_lng',
                'destination_lat',
                'destination_lng',
                'route_polyline',
                'distance',
                'duration',
                'route_index'
            ]);
        });
    }
};

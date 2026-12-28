<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('travel_packages', function (Blueprint $table) {
            $table->id();

            $table->string('destination');
            $table->unsignedInteger('duration_days');

            $table->date('travel_start_date');
            $table->date('travel_end_date');

            $table->string('season');
            $table->decimal('price_per_person', 10, 2);

            $table->unsignedInteger('available_seats');

            $table->enum('status', ['active', 'inactive'])
                  ->default('active');

            $table->text('inclusions')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('travel_packages');
    }
};

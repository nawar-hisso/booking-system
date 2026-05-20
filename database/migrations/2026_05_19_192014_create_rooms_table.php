<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rooms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hotel_id')
                ->constrained('hotels')
                ->cascadeOnDelete();
            $table->string('name');
            $table->decimal('price_per_night', 10, 2);
            $table->unsignedSmallInteger('max_occupancy');
            $table->unsignedSmallInteger('available_rooms');
            $table->timestamps();

            // helps the search query filter rooms fast
            $table->index(['hotel_id', 'max_occupancy', 'available_rooms'], 'rooms_search_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};

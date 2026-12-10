<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('inpost_tracking_events', function(Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('tracking_number');
            $table->string('status')->nullable();
            $table->timestamp('event_date')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inpost_tracking_events');
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('inpost_shipment_numbers', function(Blueprint $table) {
            $table->unsignedBigInteger('inpost_ident')->change();
            $table->unique('tracking_number', 'inpost_tracking_unique');
        });
    }

    public function down(): void
    {
        Schema::table('inpost_shipment_numbers', function(Blueprint $table) {
            $table->string('inpost_ident')->change();
            $table->dropUnique('inpost_tracking_unique');
        });
    }
};

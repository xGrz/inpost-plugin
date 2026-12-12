<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('inpost_shipment_numbers', function(Blueprint $table) {
            $table
                ->unsignedBigInteger('dispatch_order_id')
                ->after('return_tracking_number')
                ->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('inpost_shipment_numbers', function(Blueprint $table) {
            $table->dropColumn('dispatch_order_id');
        });
    }
};

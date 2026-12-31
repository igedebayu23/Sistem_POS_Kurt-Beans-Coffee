<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('stock_adjustments', function (Blueprint $table) {
            $table->enum('type', ['waste', 'opname', 'internal_use', 'sales_use'])->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::table('stock_adjustments')->where('type', 'sales_use')->exists()) {
            throw new RuntimeException('Cannot roll back while sales stock adjustments exist.');
        }

        Schema::table('stock_adjustments', function (Blueprint $table) {
            $table->enum('type', ['waste', 'opname', 'internal_use'])->change();
        });
    }
};

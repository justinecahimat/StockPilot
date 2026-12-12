<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Store fractional inventory quantities consistently with the stock
     * movement forms and stock-in / stock-out records.
     */
    public function up(): void
    {
        if (! Schema::hasTable('ingredients')) {
            return;
        }

        Schema::table('ingredients', function (Blueprint $table) {
            $table->decimal('quantity', 10, 2)->default(0)->change();
            $table->decimal('min_quantity', 10, 2)->default(0)->change();
        });
    }

    /**
     * Revert only when no fractional quantities would be lost.
     */
    public function down(): void
    {
        if (! Schema::hasTable('ingredients')) {
            return;
        }

        $hasFractionalValues = DB::table('ingredients')
            ->whereRaw('quantity <> FLOOR(quantity)')
            ->orWhereRaw('min_quantity <> FLOOR(min_quantity)')
            ->exists();

        if ($hasFractionalValues) {
            throw new RuntimeException(
                'Cannot roll back ingredient quantity precision while fractional stock values exist.'
            );
        }

        Schema::table('ingredients', function (Blueprint $table) {
            $table->integer('quantity')->default(0)->change();
            $table->integer('min_quantity')->default(0)->change();
        });
    }
};

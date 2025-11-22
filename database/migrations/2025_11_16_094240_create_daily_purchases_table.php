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
        Schema::create('daily_purchases', function (Blueprint $table) {
            $table->id();
             $table->foreignId('inventory_id')->constrained('inventories')->onDelete('cascade');
            $table->integer('qty');
            $table->date('purchase_date');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
         Schema::disableForeignKeyConstraints();
        Schema::dropIfExists('daily_purchases');
        Schema::enableForeignKeyConstraints();
    }
};

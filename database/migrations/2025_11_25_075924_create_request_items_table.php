<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('request_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('request_id')
                ->constrained('requests')
                ->onDelete('cascade');

             $table->date('date')->nullable();
            $table->string('item_name');       // corrected
            $table->string('quantity');
            $table->string('unit');
            $table->string('unit_price')->nullable(); // corrected
            $table->string('amount')->nullable();
            $table->string('supplier')->nullable();
            $table->text('description')->nullable();
            $table->string('control_number')->unique()->nullable();


            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('request_items');
    }
};

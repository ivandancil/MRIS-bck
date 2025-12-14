<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventories', function (Blueprint $table) {
            $table->id();
            $table->string('item_code')->unique(); // ✅ required
            $table->string('item_name'); // 
            $table->string('category');
            $table->string('model')->nullable();
            $table->integer('qty');
            $table->string('unit');
            $table->decimal('unit_cost', 10, 2);
            $table->string('supplier')->nullable();
            $table->date('last_purchased')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints(); // Prevent foreign key errors
        Schema::dropIfExists('inventories');
        Schema::enableForeignKeyConstraints();
    }
};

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
        Schema::create('ink_items', function (Blueprint $table) {
            $table->id();
            $table->string('ink_code')->unique();
            $table->string('manufacturer')->nullable();
            $table->string('color')->nullable();
            $table->unsignedInteger('minimum_stock_alert')->default(0);
            $table->text('notes')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ink_items');
    }
};

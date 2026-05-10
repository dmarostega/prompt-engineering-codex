<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('store_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('category')->nullable();
            $table->string('internal_code')->nullable();
            $table->string('default_unit', 20)->default('un');
            $table->timestamps();

            $table->index(['store_id', 'name']);
            $table->unique(['store_id', 'internal_code']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};

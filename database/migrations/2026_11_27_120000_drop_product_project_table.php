<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * The portfolio and the price catalogue are independent: projects no longer link to products.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('product_project');
    }

    public function down(): void
    {
        Schema::create('product_project', function (Blueprint $table) {
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->primary(['product_id', 'project_id']);
        });
    }
};

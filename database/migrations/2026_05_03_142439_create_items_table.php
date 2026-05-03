<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('items', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->enum('type', ['game', 'console', 'accessory']);
            $table->string('platform', 50)->nullable();
            $table->string('serial_number', 50)->unique()->nullable();
            $table->enum('condition', ['good', 'fair', 'damaged', 'lost'])->default('good');
            $table->enum('status', ['available', 'borrowed', 'damaged', 'lost', 'under_repair'])->default('available');
            $table->decimal('replacement_cost', 10, 2)->default(0);
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
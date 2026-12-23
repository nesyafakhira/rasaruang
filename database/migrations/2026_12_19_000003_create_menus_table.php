<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('menus', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->string('name', 150);
            $table->text('description')->nullable();
            $table->decimal('price', 12, 2)->unsigned();
            $table->unsignedInteger('stock')->default(0);
            $table->enum('spice_level', ['none', 'mild', 'medium', 'hot'])->default('none');
            $table->string('image', 255)->nullable();
            $table->boolean('is_available')->default(true);
            $table->timestamps();
            $table->softDeletes(); // menu yang punya riwayat transaksi tidak dihapus permanen

            $table->index(['is_available', 'category_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menus');
    }
};

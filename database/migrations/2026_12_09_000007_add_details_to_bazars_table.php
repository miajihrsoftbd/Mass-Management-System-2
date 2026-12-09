<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('bazars', function (Blueprint $table): void {
            $table->string('quantity_unit', 30)->default('unit')->after('quantity');
            $table->string('category')->nullable()->after('purchaser');
            $table->text('description')->nullable()->after('category');
            $table->string('receipt_path')->nullable()->after('description');
        });
    }

    public function down(): void
    {
        Schema::table('bazars', function (Blueprint $table): void {
            $table->dropColumn(['quantity_unit', 'category', 'description', 'receipt_path']);
        });
    }
};

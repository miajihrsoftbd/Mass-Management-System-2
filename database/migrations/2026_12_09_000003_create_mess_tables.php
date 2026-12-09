<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('members', function (Blueprint $table) { $table->id(); $table->string('name'); $table->string('username')->unique(); $table->string('phone')->nullable(); $table->string('role')->default('member'); $table->date('joining_date')->nullable(); $table->string('status')->default('active'); $table->timestamps(); });
        Schema::create('meals', function (Blueprint $table) { $table->id(); $table->foreignId('member_id')->nullable()->constrained()->nullOnDelete(); $table->string('meal_type'); $table->decimal('weight', 6, 2)->default(1); $table->date('meal_date'); $table->timestamps(); });
        Schema::create('bazars', function (Blueprint $table) { $table->id(); $table->string('item_name'); $table->decimal('quantity', 10, 2); $table->decimal('unit_price', 12, 2); $table->decimal('total_price', 12, 2); $table->string('purchaser'); $table->date('bazar_date'); $table->timestamps(); });
        Schema::create('deposits', function (Blueprint $table) { $table->id(); $table->foreignId('member_id')->constrained()->cascadeOnDelete(); $table->decimal('amount', 12, 2); $table->date('payment_date'); $table->string('method'); $table->timestamps(); });
        Schema::create('expenses', function (Blueprint $table) { $table->id(); $table->string('category'); $table->decimal('amount', 12, 2); $table->date('expense_date'); $table->text('note')->nullable(); $table->timestamps(); });
    }
    public function down(): void { Schema::dropIfExists('expenses'); Schema::dropIfExists('deposits'); Schema::dropIfExists('bazars'); Schema::dropIfExists('meals'); Schema::dropIfExists('members'); }
};

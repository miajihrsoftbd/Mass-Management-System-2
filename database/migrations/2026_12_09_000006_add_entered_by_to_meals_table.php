<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('meals', function (Blueprint $table): void {
            $table->foreignId('entered_by')->nullable()->after('member_id')->constrained('users')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('meals', function (Blueprint $table): void {
            $table->dropForeign(['entered_by']);
            $table->dropColumn('entered_by');
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('members', function (Blueprint $table): void {
            $table->string('email')->nullable()->after('phone');
            $table->text('present_address')->nullable()->after('email');
            $table->text('permanent_address')->nullable()->after('present_address');
            $table->string('emergency_contact')->nullable()->after('permanent_address');
            $table->string('guardian_information')->nullable()->after('emergency_contact');
            $table->text('personal_notes')->nullable()->after('guardian_information');
        });

        Schema::create('member_documents', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('member_id')->constrained()->cascadeOnDelete();
            $table->string('document_type');
            $table->string('document_name');
            $table->string('file_path');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('member_documents');
        Schema::table('members', function (Blueprint $table): void {
            $table->dropColumn(['email', 'present_address', 'permanent_address', 'emergency_contact', 'guardian_information', 'personal_notes']);
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('members', function (Blueprint $table) {
            $table->string('profile_photo')->nullable();
        });

        Schema::create('mess_months', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->date('starts_on');
            $table->date('ends_on');
            $table->foreignId('manager_id')->nullable()->constrained('members')->nullOnDelete();
            $table->string('status')->default('active')->index();
            $table->timestamps();
        });

        Schema::create('meal_schedules', function (Blueprint $table) {
            $table->id();
            $table->date('scheduled_for')->index();
            $table->string('meal_type');
            $table->string('menu');
            $table->time('serving_time')->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamps();
            $table->unique(['scheduled_for', 'meal_type']);
        });

        Schema::create('notices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('publisher_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('publisher_role');
            $table->string('publisher_name');
            $table->string('publisher_photo')->nullable();
            $table->string('type')->default('notice');
            $table->string('title');
            $table->text('description');
            $table->timestamp('published_at')->useCurrent();
            $table->dateTime('event_at')->nullable();
            $table->timestamps();
            $table->index(['publisher_role', 'published_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notices');
        Schema::dropIfExists('meal_schedules');
        Schema::dropIfExists('mess_months');
        Schema::table('members', function (Blueprint $table) {
            $table->dropColumn('profile_photo');
        });
    }
};

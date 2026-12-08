<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $t) {
            $t->string('employee_no')->nullable()->unique();
            $t->string('department')->nullable();
            $t->string('position')->nullable();
            $t->date('joined_at')->nullable();
            $t->unsignedTinyInteger('leave_quota')->default(12);
        });

        Schema::create('attendances', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->date('date');
            $t->time('check_in');
            $t->time('check_out')->nullable();
            $t->string('mode')->default('office');
            $t->boolean('late')->default(false);
            $t->string('note')->nullable();
            $t->timestamps();
            $t->unique(['user_id', 'date']);
        });

        Schema::create('leave_requests', function (Blueprint $t) {
            $t->id();
            $t->foreignId('user_id')->constrained()->cascadeOnDelete();
            $t->string('type');
            $t->date('start_date');
            $t->date('end_date');
            $t->unsignedTinyInteger('days');
            $t->string('reason');
            $t->string('status')->default('pending');
            $t->foreignId('reviewer_id')->nullable()->constrained('users')->nullOnDelete();
            $t->timestamp('reviewed_at')->nullable();
            $t->string('review_note')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('leave_requests');
        Schema::dropIfExists('attendances');
        Schema::table('users', fn (Blueprint $t) => $t->dropColumn(['employee_no', 'department', 'position', 'joined_at', 'leave_quota']));
    }
};

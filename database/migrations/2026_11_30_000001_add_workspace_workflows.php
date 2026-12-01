<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        foreach (['pages', 'posts'] as $name) {
            Schema::table($name, fn (Blueprint $table) => $table->timestamp('published_at')->nullable()->index());
            DB::table($name)->update(['published_at' => now()]);
        }

        Schema::table('employees', function (Blueprint $table) {
            $table->string('department')->nullable();
            $table->date('hired_at')->nullable();
            $table->string('status')->default('active')->index();
            $table->foreignId('user_id')->nullable()->unique()->constrained()->nullOnDelete();
        });

        Schema::table('employee_files', fn (Blueprint $table) => $table->string('file_name')->nullable());

        Schema::table('leave_requests', function (Blueprint $table) {
            $table->string('status')->default('pending')->index();
            $table->foreignId('decided_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('decided_at')->nullable();
            $table->string('decision_note')->nullable();
        });

        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('subject');
            $table->text('message');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_messages');
        Schema::table('leave_requests', function (Blueprint $table) {
            $table->dropConstrainedForeignId('decided_by');
            $table->dropIndex(['status']);
            $table->dropColumn(['status', 'decided_at', 'decision_note']);
        });
        Schema::table('employee_files', fn (Blueprint $table) => $table->dropColumn('file_name'));
        Schema::table('employees', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropUnique(['user_id']);
            $table->dropIndex(['status']);
            $table->dropColumn(['user_id', 'department', 'hired_at', 'status']);
        });
        foreach (['pages', 'posts'] as $name) {
            Schema::table($name, function (Blueprint $table) {
                $table->dropIndex(['published_at']);
                $table->dropColumn('published_at');
            });
        }
    }
};

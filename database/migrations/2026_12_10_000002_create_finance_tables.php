<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('expense_categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name', 60);
            $table->string('color', 7)->nullable();
            $table->timestamps();
            $table->unique(['user_id', 'name']);
        });

        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('expense_category_id')->constrained()->restrictOnDelete();
            $table->unsignedBigInteger('amount'); // rupiah, bilangan bulat
            $table->timestampTz('spent_at');
            $table->string('note')->nullable();
            $table->softDeletes();
            $table->timestamps();
            $table->index(['user_id', 'spent_at']);
        });

        Schema::create('income_sources', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name', 60);
            $table->string('color', 7)->nullable();
            $table->timestamps();
            $table->unique(['user_id', 'name']);
        });

        Schema::create('incomes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('income_source_id')->constrained()->restrictOnDelete();
            $table->unsignedBigInteger('amount');
            $table->timestampTz('received_at');
            $table->string('note')->nullable();
            $table->softDeletes();
            $table->timestamps();
            $table->index(['user_id', 'received_at']);
        });

        Schema::create('savings_goals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->unsignedBigInteger('target_amount');
            $table->date('target_date')->nullable();
            $table->string('status', 10)->default('active');
            $table->softDeletes();
            $table->timestamps();
        });

        Schema::create('savings_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('savings_goal_id')->constrained()->cascadeOnDelete();
            $table->string('type', 10); // deposit | withdrawal
            $table->unsignedBigInteger('amount');
            $table->string('note')->nullable();
            $table->timestampTz('occurred_at');
            $table->timestamps();
            $table->index(['savings_goal_id', 'occurred_at']);
        });

        Schema::create('activity_categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('name', 60);
            $table->boolean('tracks_amount')->default(true);
            $table->timestamps();
            $table->unique(['user_id', 'name']);
        });

        Schema::create('activity_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('activity_category_id')->constrained()->restrictOnDelete();
            $table->string('name');
            $table->unsignedBigInteger('amount')->nullable();
            $table->text('description')->nullable();
            $table->timestampTz('occurred_at');
            $table->softDeletes();
            $table->timestamps();
            $table->index(['user_id', 'activity_category_id', 'occurred_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_records');
        Schema::dropIfExists('activity_categories');
        Schema::dropIfExists('savings_transactions');
        Schema::dropIfExists('savings_goals');
        Schema::dropIfExists('incomes');
        Schema::dropIfExists('income_sources');
        Schema::dropIfExists('expenses');
        Schema::dropIfExists('expense_categories');
    }
};

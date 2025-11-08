<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('investments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->decimal('amount', 20, 2);
            $table->string('currency', 3)->default('IDR');
            $table->enum('type', ['equity', 'debt', 'grant', 'other'])->default('equity');
            $table->date('investment_date');
            $table->text('description')->nullable();
            $table->string('source')->nullable()->comment('Sumber dana');
            $table->boolean('is_verified')->default(false);
            $table->timestamps();
            $table->softDeletes();
            
            $table->index('project_id');
            $table->index('investment_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('investments');
    }
};

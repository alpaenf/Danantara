<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->enum('type', ['annual', 'quarterly', 'financial', 'sustainability', 'other'])->default('quarterly');
            $table->integer('year');
            $table->integer('quarter')->nullable()->comment('1-4 for quarterly reports');
            $table->string('file_path')->nullable();
            $table->string('file_name')->nullable();
            $table->integer('file_size')->nullable()->comment('Size in bytes');
            $table->string('cover_image')->nullable();
            $table->integer('download_count')->default(0);
            $table->boolean('is_published')->default(true);
            $table->date('report_date')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            $table->index('type');
            $table->index('year');
            $table->index('is_published');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};

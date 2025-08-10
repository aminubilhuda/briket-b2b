<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('galleries', function (Blueprint $table) {
            $table->id();
            $table->string('title', 255)->nullable();
            $table->text('description')->nullable();
            $table->string('file_path', 500);
            $table->string('file_type', 50); // 'image' or 'video'
            $table->string('mime_type', 100);
            $table->unsignedBigInteger('size'); // bytes
            $table->boolean('is_published')->default(true);
            $table->unsignedInteger('order')->default(0);
            $table->unsignedBigInteger('uploaded_by')->nullable(); // Relates to users table
            $table->timestamp('uploaded_at')->useCurrent();
            $table->timestamps();
            
            // Indexes
            $table->index(['order', 'is_published']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('galleries');
    }
};
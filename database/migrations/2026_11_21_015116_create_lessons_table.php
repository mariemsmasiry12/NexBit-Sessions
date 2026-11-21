
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lessons', function (Blueprint $table) {
            $table->id();

            $table->foreignId('course_id')
                ->constrained('courses')
                ->cascadeOnDelete();

            $table->string('title', 200);

            $table->text('description')->nullable();

            $table->longText('content')->nullable();

            $table->string('video_url')->nullable();

            $table->unsignedInteger('duration')->default(0);

            $table->unsignedInteger('sort_order')->default(0);

            $table->boolean('is_free')->default(false);

            $table->boolean('is_published')->default(false);

            $table->timestamps();

            $table->index(['course_id', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lessons');
    }
};

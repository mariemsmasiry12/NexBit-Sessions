
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->id();

            $table->foreignId('instructor_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('category_id')
                ->constrained('categories')
                ->restrictOnDelete();

            $table->string('title', 200);
            $table->string('slug', 220)->unique();

            $table->text('description')->nullable();

            $table->string('thumbnail')->nullable();

            $table->decimal('price', 10, 2)->default(0);

            $table->string('level')->default('beginner');

            $table->string('status')->default('draft');

            $table->timestamps();

            $table->index(['category_id', 'status']);
            $table->index(['instructor_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};

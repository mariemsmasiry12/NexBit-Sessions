
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('student_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('course_id')
                ->constrained('courses')
                ->restrictOnDelete();

            $table->decimal('amount', 10, 2);

            $table->string('currency', 3)->default('EGP');

            $table->string('payment_method')->nullable();

            $table->string('transaction_id')->nullable()->unique();

            $table->string('status')->default('pending');

            $table->timestamp('paid_at')->nullable();

            $table->timestamps();

            $table->index(['student_id', 'status']);
            $table->index(['course_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};

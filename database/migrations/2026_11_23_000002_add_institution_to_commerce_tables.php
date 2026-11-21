<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private array $tables = ['categories', 'courses', 'enrollments', 'reviews', 'payments', 'certificates'];

    public function up(): void
    {
        foreach ($this->tables as $name) {
            Schema::table($name, function (Blueprint $table) {
                $table->foreignId('institution_id')->nullable()->after('id')
                    ->constrained()->restrictOnDelete();
            });
        }

        Schema::table('courses', function (Blueprint $table) {
            $table->foreignId('track_id')->nullable()->after('category_id')
                ->constrained()->nullOnDelete();
        });

        // يدعم الدفع اليدوي (الأدمن يسجّل) وبوابة الدفع بعدين، بنفس الجدول.
        Schema::table('payments', function (Blueprint $table) {
            $table->foreignId('enrollment_id')->nullable()->after('course_id')
                ->constrained()->nullOnDelete();
            $table->string('provider')->default('manual')->after('payment_method'); // manual | اسم البوابة
            $table->foreignId('recorded_by')->nullable()->after('provider')
                ->constrained('users')->nullOnDelete();
            $table->string('receipt_path')->nullable()->after('transaction_id');
            $table->text('notes')->nullable();
            $table->json('meta')->nullable(); // رد البوابة لو اتضافت
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropConstrainedForeignId('enrollment_id');
            $table->dropConstrainedForeignId('recorded_by');
            $table->dropColumn(['provider', 'receipt_path', 'notes', 'meta']);
        });

        Schema::table('courses', function (Blueprint $table) {
            $table->dropConstrainedForeignId('track_id');
        });

        foreach (array_reverse($this->tables) as $name) {
            Schema::table($name, function (Blueprint $table) {
                $table->dropConstrainedForeignId('institution_id');
            });
        }
    }
};

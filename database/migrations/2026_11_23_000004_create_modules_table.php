<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('modules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workshop_session_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('kind')->default('core'); // core | extended
            $table->unsignedSmallInteger('position')->default(0);
            $table->unsignedSmallInteger('minutes')->nullable();
            $table->json('content')->nullable(); // blocks
            $table->timestamps();

            $table->index(['workshop_session_id', 'position']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('modules');
    }
};

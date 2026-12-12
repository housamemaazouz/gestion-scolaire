<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('grades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('subject_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('term')->default(1);
            $table->decimal('mark', 4, 2)->nullable()->comment('النقطة من 20');
            $table->timestamps();

            $table->unique(['student_id', 'subject_id', 'term']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('grades');
    }
};

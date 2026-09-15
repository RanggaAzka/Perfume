<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fragrance_note_refill', function (Blueprint $table) {
            $table->id();
            $table->foreignId('refill_id')->constrained()->cascadeOnDelete();
            $table->foreignId('fragrance_note_id')->constrained()->cascadeOnDelete();
            $table->string('position')->default('heart');
            $table->timestamps();

            $table->unique(['refill_id', 'fragrance_note_id'], 'refill_note_unique');
        });

        if (Schema::hasColumn('refills', 'is_active')) {
            try {
                Schema::table('refills', function (Blueprint $table) {
                    $table->dropIndex(['is_active']);
                });
            } catch (\Throwable) {
            }

            Schema::table('refills', function (Blueprint $table) {
                $table->dropColumn('is_active');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('fragrance_note_refill');

        if (! Schema::hasColumn('refills', 'is_active')) {
            Schema::table('refills', function (Blueprint $table) {
                $table->boolean('is_active')->default(true)->index();
            });
        }
    }
};

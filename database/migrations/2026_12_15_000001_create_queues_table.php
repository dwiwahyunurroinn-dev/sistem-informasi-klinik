<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('queues', function (Blueprint $table) {
            $table->id();
            $table->foreignId('registration_id')
                ->unique()
                ->constrained('registrations')
                ->cascadeOnDelete();
            $table->unsignedInteger('queue_number');
            $table->string('status')->default('waiting');
            $table->timestamps();
            $table->index(['created_at', 'queue_number']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('queues');
    }
};

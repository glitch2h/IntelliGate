
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('device_events', function (Blueprint $table) {
            $table->id();

            $table->foreignId('device_id')
                ->constrained('devices')
                ->cascadeOnDelete();

            $table->string('event_type', 50);
            $table->json('payload')->nullable();

            $table->enum('processing_status', [
                'RECEIVED',
                'PROCESSED',
                'FAILED',
            ])->default('RECEIVED');

            $table->text('error_message')->nullable();

            $table->timestamp('occurred_at')->nullable();

            $table->timestamps();

            $table->index(['device_id', 'event_type']);
            $table->index('processing_status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('device_events');
    }
};

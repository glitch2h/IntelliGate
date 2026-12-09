
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('device_commands', function (Blueprint $table) {
            $table->id();

            $table->foreignId('device_id')
                ->constrained('devices')
                ->cascadeOnDelete();

            $table->string('command_type', 50);
            $table->json('payload')->nullable();

            $table->enum('status', [
                'PENDING',
                'PROCESSING',
                'ACKNOWLEDGED',
                'FAILED',
                'EXPIRED',
            ])->default('PENDING');

            $table->timestamp('expires_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamp('acknowledged_at')->nullable();

            $table->text('response_message')->nullable();

            $table->timestamps();

            $table->index(['device_id', 'status', 'id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('device_commands');
    }
};

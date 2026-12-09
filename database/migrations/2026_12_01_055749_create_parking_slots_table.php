
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('parking_slots', function (Blueprint $table) {
            $table->id();

            $table->string('slot_code')->unique();
            $table->string('slot_name');

            $table->enum('status', [
                'AVAILABLE',
                'RESERVED',
                'OCCUPIED',
            ])->default('AVAILABLE');

            $table->boolean('sensor_occupied')->default(false);

            $table->timestamp('reserved_at')->nullable();
            $table->timestamp('occupied_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('parking_slots');
    }
};

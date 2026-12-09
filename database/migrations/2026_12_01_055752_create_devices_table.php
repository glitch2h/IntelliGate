
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('devices', function (Blueprint $table) {
            $table->id();

            $table->string('device_code')->unique();
            $table->string('device_name');

            $table->string('api_token_hash', 64)->unique();

            $table->string('firmware_version')->nullable();

            $table->enum('status', [
                'ONLINE',
                'OFFLINE',
            ])->default('OFFLINE');

            $table->timestamp('last_seen_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('devices');
    }
};

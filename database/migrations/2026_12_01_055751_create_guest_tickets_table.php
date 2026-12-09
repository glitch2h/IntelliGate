
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('guest_tickets', function (Blueprint $table) {
            $table->id();

            $table->foreignId('parking_session_id')
                ->unique()
                ->constrained('parking_sessions')
                ->cascadeOnDelete();

            $table->string('token', 128)->unique();

            $table->timestamp('expires_at')->nullable();
            $table->timestamp('exit_confirmed_at')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('guest_tickets');
    }
};

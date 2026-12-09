
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('parking_sessions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('parking_slot_id')
                ->constrained('parking_slots')
                ->restrictOnDelete();

            $table->foreignId('parking_member_id')
                ->nullable()
                ->constrained('parking_members')
                ->nullOnDelete();

            $table->foreignId('rfid_card_id')
                ->nullable()
                ->constrained('rfid_cards')
                ->nullOnDelete();

            $table->string('session_code')->unique();

            $table->enum('visitor_type', [
                'MEMBER',
                'GUEST',
            ]);

            $table->enum('status', [
                'PENDING_ENTRY',
                'ACTIVE',
                'EXIT_PENDING',
                'COMPLETED',
                'CANCELLED',
            ])->default('PENDING_ENTRY');

            $table->timestamp('entry_at')->nullable();
            $table->timestamp('exit_at')->nullable();

            $table->timestamps();

            $table->index(['status', 'visitor_type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('parking_sessions');
    }
};

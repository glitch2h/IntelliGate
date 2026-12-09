<?php

use Illuminate\Support\Facades\Route;
use App\Models\ParkingSlot;
use App\Models\GuestTicket;
use App\Http\Controllers\OtsAuthController;
use App\Http\Controllers\OtsParkingController;

// TIKET PARKIR DIGITAL PENGUNJUNG
Route::get('/ticket/{token}', function (string $token) {
    $ticket = GuestTicket::with('parkingSession.parkingSlot')
        ->where('token', $token)
        ->firstOrFail();

    if ($ticket->expires_at && $ticket->expires_at->isPast()) {
        abort(410, 'Tiket parkir sudah kedaluwarsa.');
    }

    return view('tickets.show', compact('ticket'));
})->name('guest-ticket.show');

// DATA STATUS PARKIR PUBLIK
Route::get('/parking-status', function () {
    $slots = ParkingSlot::orderBy('slot_code')->get([
        'slot_code',
        'slot_name',
        'status',
    ]);

    return response()->json([
        'success' => true,
        'updated_at' => now()->toIso8601String(),
        'slots' => $slots,
        'counts' => [
            'total' => $slots->count(),
            'available' => $slots->where('status', 'AVAILABLE')->count(),
            'reserved' => $slots->where('status', 'RESERVED')->count(),
            'occupied' => $slots->where('status', 'OCCUPIED')->count(),
        ],
    ]);
})->name('parking.status');
// WEBSITE PUBLIK
Route::get('/', function () {
    $slots = ParkingSlot::orderBy('slot_code')->get();

    $totalSlots = $slots->count();
    $availableSlots = $slots->where('status', 'AVAILABLE')->count();
    $reservedSlots = $slots->where('status', 'RESERVED')->count();
    $occupiedSlots = $slots->where('status', 'OCCUPIED')->count();

    return view('welcome', compact(
        'slots',
        'totalSlots',
        'availableSlots',
        'reservedSlots',
        'occupiedSlots'
    ));
});

// OPERATIONAL TOUCHSCREEN SYSTEM
Route::prefix('ots')->name('ots.')->group(function () {

    // LOGIN
    Route::get('/', [OtsAuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/', [OtsAuthController::class, 'login'])
        ->name('login.submit');

    // AREA OTS - WAJIB LOGIN
    Route::middleware('ots.auth')->group(function () {
        

        Route::get('/dashboard', function () {
            $slots = ParkingSlot::orderBy('slot_code')->get();

            $totalSlots = $slots->count();
            $availableSlots = $slots->where('status', 'AVAILABLE')->count();
            $reservedSlots = $slots->where('status', 'RESERVED')->count();
            $occupiedSlots = $slots->where('status', 'OCCUPIED')->count();

            return view('ots.dashboard', compact(
                'slots',
                'totalSlots',
                'availableSlots',
                'reservedSlots',
                'occupiedSlots'
            ));
        })->name('dashboard');

        Route::get('/slots-status', function () {
            $slots = ParkingSlot::orderBy('slot_code')->get([
                'slot_code',
                'status',
                'sensor_occupied',
            ]);

            return response()->json([
                'success' => true,
                'slots' => $slots,
                'counts' => [
                    'total' => $slots->count(),
                    'available' => $slots->where('status', 'AVAILABLE')->count(),
                    'reserved' => $slots->where('status', 'RESERVED')->count(),
                    'occupied' => $slots->where('status', 'OCCUPIED')->count(),
                ],
            ]);
        })->name('slots-status');

        Route::get('/guest-entry-event', [OtsParkingController::class, 'processGuestEntryEvent'])
            ->name('guest-entry-event');
        Route::get('/rfid-event', [OtsParkingController::class, 'rfidEvent'])
             ->name('rfid-event');

        Route::post('/select-slot', [OtsParkingController::class, 'selectMemberSlot'])
            ->name('select-slot');        Route::post('/guest-ticket', [OtsParkingController::class, 'createGuestTicket'])
            ->name('guest-ticket.create');



        Route::post('/logout', [OtsAuthController::class, 'logout'])
            ->name('logout');

    });
});
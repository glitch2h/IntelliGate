<?php

namespace App\Http\Controllers;

use App\Models\DeviceCommand;
use App\Models\DeviceEvent;
use App\Models\RfidCard;
use App\Models\ParkingSlot;
use App\Models\ParkingSession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DeviceController extends Controller
{
    /**
     * Menerima tekanan tombol fisik Guest Entry dari ESP32.
     */
    public function guestEntry(Request $request)
    {
        $device = $request->attributes->get('authenticated_device');

        $duplicate = DeviceEvent::where('device_id', $device->id)
            ->where('event_type', 'GUEST_ENTRY')
            ->where('occurred_at', '>=', now()->subSeconds(3))
            ->latest('id')
            ->first();

        if ($duplicate) {
            return response()->json([
                'success' => true,
                'message' => 'Guest Entry event already received.',
                'event_id' => $duplicate->id,
                'duplicate' => true,
            ]);
        }

        $event = DeviceEvent::create([
            'device_id' => $device->id,
            'event_type' => 'GUEST_ENTRY',
            'payload' => [
                'source' => 'PHYSICAL_BUTTON',
            ],
            'processing_status' => 'RECEIVED',
            'occurred_at' => now(),
            'consumed_at' => null,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Guest Entry event received.',
            'event_id' => $event->id,
            'duplicate' => false,
        ], 201);
    }
    /**
     * Menerima heartbeat dari ESP32.
     */
    public function heartbeat(Request $request)
    {
        $device = $request->attributes->get('authenticated_device');

        $validated = $request->validate([
            'firmware_version' => ['sometimes', 'nullable', 'string', 'max:255'],
        ]);

        if (array_key_exists('firmware_version', $validated)) {
            $device->update([
                'firmware_version' => $validated['firmware_version'],
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Heartbeat received successfully.',
            'device' => [
                'device_code' => $device->device_code,
                'status' => $device->status,
                'firmware_version' => $device->firmware_version,
                'last_seen_at' => $device->last_seen_at,
            ],
        ]);
    }

    /**
     * Menerima scan RFID.
     */
    public function rfidScan(Request $request)
    {
        $device = $request->attributes->get('authenticated_device');

        $validated = $request->validate([
            'uid' => ['required', 'string', 'max:64'],
        ]);

        $uid = strtoupper(trim($validated['uid']));

        $card = RfidCard::with('parkingMember')
            ->whereRaw('UPPER(uid) = ?', [$uid])
            ->first();

        $payload = [
            'uid' => $uid,
            'valid' => false,
            'reason' => null,
        ];

        if (! $card) {
            $payload['reason'] = 'CARD_NOT_REGISTERED';
        } elseif (
            ! $card->is_active ||
            ! $card->parkingMember ||
            ! $card->parkingMember->is_active
        ) {
            $payload['reason'] = 'CARD_INACTIVE';
        } else {
            $member = $card->parkingMember;

            $hasActiveSession = $member->parkingSessions()
                ->whereIn('status', [
                    'PENDING_ENTRY',
                    'ACTIVE',
                    'EXIT_PENDING',
                ])
                ->exists();

            if ($hasActiveSession) {
                $payload['reason'] = 'ACTIVE_SESSION';
            } else {
                $card->update([
                    'last_used_at' => now(),
                ]);

                $payload = [
                    'uid' => $uid,
                    'valid' => true,
                    'reason' => null,
                    'member' => [
                        'id' => $member->id,
                        'member_code' => $member->member_code,
                        'name' => $member->name,
                        'vehicle_plate' => $member->vehicle_plate,
                    ],
                ];
            }
        }

        $kioskToken = bin2hex(random_bytes(32));

        $event = DeviceEvent::create([
            'device_id' => $device->id,
            'event_type' => 'RFID_SCAN',
            'payload' => $payload,
            'processing_status' => 'RECEIVED',
            'kiosk_token_hash' => hash('sha256', $kioskToken),
            'consumed_at' => null,
            'occurred_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'RFID scan received.',
            'event_id' => $event->id,
            'valid' => $payload['valid'],
            'reason' => $payload['reason'],
            'kiosk_token' => $kioskToken,
        ]);
    }

    /**
     * Menerima data sensor ultrasonik.
     * Mengaktifkan sesi ketika kendaraan memasuki slot RESERVED.
     */
    public function sensorUpdate(Request $request)
    {
        $device = $request->attributes->get('authenticated_device');

        $validated = $request->validate([
            'slot_code' => ['required', 'string', 'exists:parking_slots,slot_code'],
            'distance_cm' => ['required', 'numeric', 'min:0', 'max:500'],
            'occupied' => ['required', 'boolean'],
        ]);

        $result = DB::transaction(function () use ($device, $validated) {
            $slot = ParkingSlot::where('slot_code', $validated['slot_code'])
                ->lockForUpdate()
                ->firstOrFail();

            $occupied = (bool) $validated['occupied'];

            $slot->sensor_occupied = $occupied;

            $session = null;

            if ($occupied && $slot->status === 'RESERVED') {
                $session = ParkingSession::where('parking_slot_id', $slot->id)
                    ->where('status', 'PENDING_ENTRY')
                    ->lockForUpdate()
                    ->latest()
                    ->first();

                if ($session) {
                    $session->update([
                        'status' => 'ACTIVE',
                        'entry_at' => now(),
                    ]);

                    $slot->status = 'OCCUPIED';
                }
            }

            $slot->save();

            $event = DeviceEvent::create([
                'device_id' => $device->id,
                'event_type' => 'SENSOR_UPDATE',
                'payload' => [
                    'slot_code' => $slot->slot_code,
                    'distance_cm' => (float) $validated['distance_cm'],
                    'occupied' => $occupied,
                ],
                'processing_status' => 'PROCESSED',
                'occurred_at' => now(),
            ]);

            return [
                'slot' => $slot->fresh(),
                'session' => $session,
                'event_id' => $event->id,
            ];
        });

        return response()->json([
            'success' => true,
            'message' => 'Sensor data received successfully.',
            'event_id' => $result['event_id'],
            'slot' => [
                'slot_code' => $result['slot']->slot_code,
                'status' => $result['slot']->status,
                'sensor_occupied' => $result['slot']->sensor_occupied,
                'distance_cm' => (float) $validated['distance_cm'],
            ],
            'session' => $result['session'] ? [
                'session_code' => $result['session']->session_code,
                'status' => $result['session']->status,
                'entry_at' => $result['session']->entry_at,
            ] : null,
        ]);
    }

    /**
     * Mengirim satu command antrean kepada ESP32.
     */
    public function nextCommand(Request $request)
    {
        $device = $request->attributes->get('authenticated_device');

        $command = DB::transaction(function () use ($device) {
            DeviceCommand::where('device_id', $device->id)
                ->where('status', 'PENDING')
                ->where('expires_at', '<=', now())
                ->update(['status' => 'EXPIRED']);

            $command = DeviceCommand::where('device_id', $device->id)
                ->where('status', 'PENDING')
                ->where(function ($query) {
                    $query->whereNull('expires_at')
                        ->orWhere('expires_at', '>', now());
                })
                ->orderBy('id')
                ->lockForUpdate()
                ->first();

            if (! $command) {
                return null;
            }

            $command->update([
                'status' => 'PROCESSING',
                'delivered_at' => now(),
            ]);

            return $command->fresh();
        });

        if (! $command) {
            return response()->json([
                'success' => true,
                'command' => null,
            ]);
        }

        return response()->json([
            'success' => true,
            'command' => [
                'id' => $command->id,
                'type' => $command->command_type,
                'payload' => $command->payload,
                'expires_at' => $command->expires_at,
            ],
        ]);
    }

    /**
     * Menerima konfirmasi eksekusi command dari ESP32.
     */
    public function acknowledgeCommand(Request $request, int $commandId)
    {
        $device = $request->attributes->get('authenticated_device');

        $validated = $request->validate([
            'success' => ['required', 'boolean'],
            'message' => ['nullable', 'string', 'max:255'],
        ]);

        $result = DB::transaction(function () use (
            $device,
            $commandId,
            $validated
        ) {
            $command = DeviceCommand::where('id', $commandId)
                ->where('device_id', $device->id)
                ->lockForUpdate()
                ->first();

            if (! $command) {
                return [
                    'error' => 'Command tidak ditemukan.',
                    'status' => 404,
                ];
            }

            if (in_array($command->status, ['ACKNOWLEDGED', 'FAILED'])) {
                return [
                    'success' => true,
                    'message' => 'Command sudah pernah dikonfirmasi.',
                    'status_command' => $command->status,
                ];
            }

            if ($command->status !== 'PROCESSING') {
                return [
                    'error' => 'Command belum dikirim atau sudah kedaluwarsa.',
                    'status' => 409,
                ];
            }

            if ($command->expires_at && $command->expires_at->isPast()) {
                $command->update(['status' => 'EXPIRED']);

                return [
                    'error' => 'Command sudah kedaluwarsa.',
                    'status' => 410,
                ];
            }

            $success = (bool) $validated['success'];

            $command->update([
                'status' => $success ? 'ACKNOWLEDGED' : 'FAILED',
                'acknowledged_at' => now(),
                'response_message' => $validated['message'] ?? null,
            ]);

            // Jika palang gagal dibuka, batalkan sesi yang belum masuk.
            if (! $success) {
                $sessionCode = $command->payload['session_code'] ?? null;

                if ($sessionCode) {
                    $session = ParkingSession::where(
                        'session_code',
                        $sessionCode
                    )->lockForUpdate()->first();

                    if ($session && $session->status === 'PENDING_ENTRY') {
                        $session->update([
                            'status' => 'CANCELLED',
                        ]);

                        $slot = ParkingSlot::whereKey(
                            $session->parking_slot_id
                        )->lockForUpdate()->first();

                        if (
                            $slot &&
                            $slot->status === 'RESERVED' &&
                            ! $slot->sensor_occupied
                        ) {
                            $slot->update([
                                'status' => 'AVAILABLE',
                                'reserved_at' => null,
                            ]);
                        }
                    }
                }
            }

            return [
                'success' => true,
                'message' => 'Konfirmasi command diterima.',
                'status_command' => $success ? 'ACKNOWLEDGED' : 'FAILED',
            ];
        });

        if (isset($result['error'])) {
            $status = $result['status'];
            unset($result['status']);

            return response()->json($result, $status);
        }

        return response()->json($result);
    }}

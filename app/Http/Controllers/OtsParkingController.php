<?php

namespace App\Http\Controllers;

use App\Models\Device;
use App\Models\DeviceCommand;
use App\Models\DeviceEvent;
use App\Models\GuestTicket;
use App\Models\ParkingSession;
use App\Models\ParkingSlot;
use App\Models\RfidCard;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OtsParkingController extends Controller
{
    /**
     * Mengambil hasil scan RFID terbaru untuk ditampilkan di OTS.
     */
    public function rfidEvent()
    {
        $event = DeviceEvent::where('event_type', 'RFID_SCAN')
            ->where('processing_status', 'RECEIVED')
            ->whereNull('consumed_at')
            ->where('occurred_at', '>=', now()->subMinutes(2))
            ->orderByDesc('id')
            ->first();

        if (! $event) {
            return response()->json([
                'success' => true,
                'event' => null,
            ]);
        }

        $payload = $event->payload ?? [];

        // Scan tidak valid langsung ditandai sudah dibaca.
        if (! ($payload['valid'] ?? false)) {
            $event->update([
                'consumed_at' => now(),
                'processing_status' => 'FAILED',
            ]);

            return response()->json([
                'success' => true,
                'event' => [
                    'id' => $event->id,
                    'valid' => false,
                    'reason' => $payload['reason'] ?? 'UNKNOWN',
                ],
            ]);
        }

        return response()->json([
            'success' => true,
            'event' => [
                'id' => $event->id,
                'valid' => true,
                'member' => $payload['member'] ?? null,
            ],
        ]);
    }

    /**
     * Anggota memilih slot parkir.
     */
    public function selectMemberSlot(Request $request)
    {
        $validated = $request->validate([
            'event_id' => ['required', 'integer'],
            'slot_code' => ['required', 'string', 'exists:parking_slots,slot_code'],
        ]);

        $result = DB::transaction(function () use ($validated) {
            $event = DeviceEvent::whereKey($validated['event_id'])
                ->lockForUpdate()
                ->first();

            if (
                ! $event ||
                $event->event_type !== 'RFID_SCAN' ||
                $event->processing_status !== 'RECEIVED' ||
                $event->consumed_at !== null
            ) {
                return [
                    'error' => 'Hasil scan RFID sudah tidak berlaku. Silakan scan ulang.',
                    'status' => 409,
                ];
            }

            $payload = $event->payload ?? [];
            $memberData = $payload['member'] ?? null;

            if (! ($payload['valid'] ?? false) || ! $memberData) {
                return [
                    'error' => 'Kartu RFID tidak valid.',
                    'status' => 422,
                ];
            }

            $card = RfidCard::whereRaw(
                'UPPER(uid) = ?',
                [strtoupper($payload['uid'] ?? '')]
            )->first();

            if (
                ! $card ||
                ! $card->is_active ||
                ! $card->parkingMember ||
                ! $card->parkingMember->is_active
            ) {
                return [
                    'error' => 'Kartu atau keanggotaan sudah tidak aktif.',
                    'status' => 422,
                ];
            }

            $member = $card->parkingMember;

            $hasActiveSession = $member->parkingSessions()
                ->whereIn('status', [
                    'PENDING_ENTRY',
                    'ACTIVE',
                    'EXIT_PENDING',
                ])
                ->exists();

            if ($hasActiveSession) {
                return [
                    'error' => 'Anggota masih memiliki sesi parkir aktif.',
                    'status' => 409,
                ];
            }

            $slot = ParkingSlot::where('slot_code', $validated['slot_code'])
                ->where('status', 'AVAILABLE')
                ->where('sensor_occupied', false)
                ->lockForUpdate()
                ->first();

            if (! $slot) {
                return [
                    'error' => 'Slot sudah tidak tersedia. Silakan pilih slot lain.',
                    'status' => 409,
                ];
            }

            $session = ParkingSession::create([
                'parking_slot_id' => $slot->id,
                'parking_member_id' => $member->id,
                'rfid_card_id' => $card->id,
                'session_code' => 'MBR-' . strtoupper(bin2hex(random_bytes(6))),
                'visitor_type' => 'MEMBER',
                'status' => 'PENDING_ENTRY',
                'entry_at' => null,
            ]);

            $slot->update([
                'status' => 'RESERVED',
                'reserved_at' => now(),
            ]);

            // Masukkan perintah buka palang ke antrean ESP32.
            DeviceCommand::create([
                'device_id' => $event->device_id,
                'command_type' => 'OPEN_ENTRY_GATE',
                'payload' => [
                    'session_code' => $session->session_code,
                    'slot_code' => $slot->slot_code,
                ],
                'status' => 'PENDING',
                'expires_at' => now()->addMinute(),
            ]);

            $event->update([
                'processing_status' => 'PROCESSED',
                'consumed_at' => now(),
            ]);

            return [
                'success' => true,
                'session_code' => $session->session_code,
                'slot_code' => $slot->slot_code,
                'member_name' => $member->name,
            ];
        });

        if (isset($result['error'])) {
            return response()->json([
                'success' => false,
                'message' => $result['error'],
            ], $result['status']);
        }

        return response()->json($result);
    }

    /**
     * Membuat sesi parkir pengunjung umum.
     */
    public function createGuestTicket()
    {
        $result = DB::transaction(function () {
            $device = Device::orderBy('id')->first();

            if (! $device) {
                return [
                    'error' => 'Perangkat ESP32 belum terdaftar.',
                    'status' => 503,
                ];
            }
            if (
                ! $device->last_seen_at ||
                \Illuminate\Support\Carbon::parse($device->last_seen_at)
                    ->lt(now()->subMinutes(2))
            ) {
                return [
                    'error' => 'Perangkat ESP32 tidak aktif. Tiket belum dibuat. Periksa koneksi perangkat.',
                    'status' => 503,
                ];
            }

            $slot = ParkingSlot::where('status', 'AVAILABLE')
                ->where('sensor_occupied', false)
                ->orderBy('slot_code')
                ->lockForUpdate()
                ->first();

            if (! $slot) {
                return [
                    'error' => 'Semua slot parkir sedang penuh.',
                    'status' => 409,
                ];
            }

            $session = ParkingSession::create([
                'parking_slot_id' => $slot->id,
                'parking_member_id' => null,
                'rfid_card_id' => null,
                'session_code' => 'GST-' . strtoupper(bin2hex(random_bytes(6))),
                'visitor_type' => 'GUEST',
                'status' => 'PENDING_ENTRY',
                'entry_at' => null,
            ]);

            $slot->update([
                'status' => 'RESERVED',
                'reserved_at' => now(),
            ]);

            $token = bin2hex(random_bytes(32));

            $ticket = GuestTicket::create([
                'parking_session_id' => $session->id,
                'token' => $token,
                'expires_at' => now()->addHours(24),
            ]);

            DeviceCommand::create([
                'device_id' => $device->id,
                'command_type' => 'OPEN_ENTRY_GATE',
                'payload' => [
                    'session_code' => $session->session_code,
                    'slot_code' => $slot->slot_code,
                    'visitor_type' => 'GUEST',
                ],
                'status' => 'PENDING',
                'expires_at' => now()->addMinutes(5),
            ]);

            return [
                'success' => true,
                'message' => 'Tiket parkir berhasil dibuat.',
                'slot_code' => $slot->slot_code,
                'session_code' => $session->session_code,
                'ticket_url' => route('guest-ticket.show', [
                    'token' => $ticket->token,
                ]),
                'command_status' => 'PENDING',
                'device_recent' => $device->last_seen_at
                    && $device->last_seen_at->gte(now()->subMinutes(2)),
            ];
        });

        if (isset($result['error'])) {
            return response()->json([
                'success' => false,
                'message' => $result['error'],
            ], $result['status']);
        }

        return response()->json($result);
    }

    /**
     * Memproses event tombol fisik Guest Entry dan membuat satu tiket.
     */
    public function processGuestEntryEvent()
    {
        $result = DB::transaction(function () {
            $event = DeviceEvent::where('event_type', 'GUEST_ENTRY')
                ->where('processing_status', 'RECEIVED')
                ->whereNull('consumed_at')
                ->orderBy('id')
                ->lockForUpdate()
                ->first();

            if (! $event) {
                return [
                    'success' => true,
                    'event' => null,
                ];
            }

            $device = Device::find($event->device_id);

            if (
                ! $device ||
                ! $device->last_seen_at ||
                $device->last_seen_at->lt(now()->subMinutes(2))
            ) {
                $event->update([
                    'processing_status' => 'FAILED',
                    'error_message' => 'Perangkat ESP32 tidak aktif.',
                    'consumed_at' => now(),
                ]);

                return [
                    'success' => false,
                    'message' => 'Perangkat ESP32 tidak aktif.',
                ];
            }

            $slot = ParkingSlot::where('status', 'AVAILABLE')
                ->where('sensor_occupied', false)
                ->orderBy('slot_code')
                ->lockForUpdate()
                ->first();

            if (! $slot) {
                $event->update([
                    'processing_status' => 'FAILED',
                    'error_message' => 'Semua slot parkir sedang penuh.',
                    'consumed_at' => now(),
                ]);

                return [
                    'success' => false,
                    'message' => 'Semua slot parkir sedang penuh.',
                ];
            }

            $session = ParkingSession::create([
                'parking_slot_id' => $slot->id,
                'parking_member_id' => null,
                'rfid_card_id' => null,
                'session_code' => 'GST-' . strtoupper(bin2hex(random_bytes(6))),
                'visitor_type' => 'GUEST',
                'status' => 'PENDING_ENTRY',
                'entry_at' => null,
            ]);

            $slot->update([
                'status' => 'RESERVED',
                'reserved_at' => now(),
            ]);

            $ticket = GuestTicket::create([
                'parking_session_id' => $session->id,
                'token' => bin2hex(random_bytes(32)),
                'expires_at' => now()->addHours(24),
            ]);

            DeviceCommand::create([
                'device_id' => $device->id,
                'command_type' => 'OPEN_ENTRY_GATE',
                'payload' => [
                    'session_code' => $session->session_code,
                    'slot_code' => $slot->slot_code,
                    'visitor_type' => 'GUEST',
                ],
                'status' => 'PENDING',
                'expires_at' => now()->addMinutes(5),
            ]);

            $event->update([
                'processing_status' => 'PROCESSED',
                'consumed_at' => now(),
                'error_message' => null,
            ]);

            return [
                'success' => true,
                'event' => [
                    'id' => $event->id,
                    'slot_code' => $slot->slot_code,
                    'session_code' => $session->session_code,
                    'ticket_url' => route('guest-ticket.show', [
                        'token' => $ticket->token,
                    ]),
                    'device_recent' => true,
                ],
            ];
        });

        if (! ($result['success'] ?? false)) {
            return response()->json($result, 409);
        }

        return response()->json($result);
    }
}

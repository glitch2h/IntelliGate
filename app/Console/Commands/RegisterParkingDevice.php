<?php

namespace App\Console\Commands;

use App\Models\Device;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

#[Signature('app:register-parking-device')]
#[Description('Register or rotate the IntelliGate ESP32 device API token')]
class RegisterParkingDevice extends Command
{
    public function handle(): int
    {
        $deviceCode = 'ESP32-PARKING-01';

        // Generate a new API token.
        $plainToken = Str::random(64);

        // Register the device or rotate its existing token.
        $device = Device::updateOrCreate(
            ['device_code' => $deviceCode],
            [
                'device_name' => 'IntelliGate ESP32 Controller',
                'api_token_hash' => hash('sha256', $plainToken),
                'status' => 'OFFLINE',
            ]
        );

        // Store the plain token in a private local file.
        $directory = storage_path('app/private');

        File::ensureDirectoryExists($directory);

        $tokenPath = $directory . '/smartparking-device-token.txt';

        File::put($tokenPath, $plainToken);

        $this->newLine();

        $this->info(
            $device->wasRecentlyCreated
                ? 'Device registered successfully!'
                : 'Device token rotated successfully!'
        );

        $this->line('Device Code: ' . $device->device_code);
        $this->info('API token saved to: ' . $tokenPath);

        $this->warn('Do not share the token file or its contents.');

        return self::SUCCESS;
    }
}

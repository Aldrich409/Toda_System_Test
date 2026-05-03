<?php

namespace App\Filament\Pages;

use App\Models\Driver;
use App\Models\Pila;
use Filament\Pages\Page;
use Filament\Notifications\Notification;

class DispatcherPila extends Page
{
    // The icon and name for the sidebar menu
    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-queue-list';
    protected static ?string $navigationLabel = 'Digital Pila';
    protected static ?string $title = 'Terminal Dispatch Queue';

    // The view file we will edit next
    protected  string $view = 'filament.pages.dispatcher-pila';

    // This variable catches the text typed by the QR Scanner
    public $scanned_code = '';

    // This runs the moment the scanner hits "Enter"
    public function processScan()
    {
        if (empty($this->scanned_code)) return;

        // Because our QR code generates a full web URL (http://.../verify/ANGONO-XYZ), 
        // we need to chop off the URL part and just grab the hash at the end.
        $parts = explode('/', $this->scanned_code);
        $hash = end($parts);

        // Find the driver in the database
        $driver = Driver::query()->where('qr_code_hash', $hash)->first();

        // If the code is fake or wrong
        if (!$driver) {
            Notification::make()->title('Invalid LGU ID!')->danger()->send();
            $this->scanned_code = '';
            return;
        }

        // Check if the driver is ALREADY waiting in line
        $existing = Pila::query()->where('driver_id', $driver->id)->where('status', 'waiting')->first();
        if ($existing) {
            Notification::make()->title('Driver is already in line!')->warning()->send();
            $this->scanned_code = '';
            return;
        }

        // Add them to the Pila!
        Pila::create([
            'driver_id' => $driver->id,
            'status' => 'waiting'
        ]);

        Notification::make()->title($driver->first_name . ' added to queue!')->success()->send();
        $this->scanned_code = ''; // Clear the input for the next scan
    }

    // This runs when the dispatcher clicks the "Depart" button
    public function depart($pilaId)
    {
        Pila::query()->where('id', $pilaId)->update(['status' => 'departed']);
        Notification::make()->title('Tricycle Departed!')->success()->send();
    }

    // This fetches all drivers currently waiting
    public function getQueueProperty()
    {
        return Pila::with(['driver', 'driver.tricycles'])
            ->where('status', 'waiting')
            ->orderBy('queued_at', 'asc')
            ->get();
    }
}
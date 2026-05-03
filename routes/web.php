<?php

use Illuminate\Support\Facades\Route;
use App\Models\Driver;
use App\Models\RideLog;
use Illuminate\Http\Request;

Route::get('/', function () {
    return redirect('admin');
});

Route::get('/verify/{hash}', function ($hash) {
    $driver = Driver::query()->where('qr_code_hash', $hash)->firstOrFail();
    return view('verify-driver', ['driver' => $driver]);
});

// NEW ROUTE TO SAVE THE COMMUTER'S RIDE
Route::post('/log-ride/{driver}', function (Request $request, Driver $driver) {
    RideLog::create([
        'driver_id' => $driver->id,
        'commuter_name' => $request->commuter_name,
        'contact_number' => $request->contact_number,
        'destination' => $request->destination,
    ]);
    
    // Send them back to the page with a success message
    return back()->with('success', 'Your ride has been securely logged with the LGU!');
});
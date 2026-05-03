<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Driver Verification</title>
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#2563eb">
    <link rel="apple-touch-icon" href="/images/logo.png">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-200 flex items-center justify-center min-h-screen p-4">

    <div class="bg-white rounded-2xl shadow-xl w-full max-w-md overflow-hidden">
        <div class="bg-red-700 p-4 text-center">
            <h1 class="text-white font-bold text-2xl tracking-wider">OFFICIAL TODA ID</h1>
            <p class="text-gray-200 font-bold text-sm">Verified LGU Database</p>
        </div>

        <div class="p-6 text-center">
            <h2 class="text-3xl font-extrabold text-gray-800">{{ $driver->first_name }} {{ $driver->last_name }}</h2>
            <p class="text-gray-500 font-medium mt-1">License: {{ $driver->license_number }}</p>

            <div class="mt-6 border-t border-gray-200 pt-6">
                <p class="text-sm text-gray-500 font-black uppercase tracking-widest">Assigned TODA</p>
                <p class="text-xl font-bold text-blue-600 mt-1">{{ $driver->toda->name ?? 'Unassigned' }}</p>
            </div>

            <div class="mt-8">
                @if($driver->status === 'active')
                    <span class="bg-green-200 text-green-800 px-6 py-3 rounded-full font-bold text-lg border border-green-500 shadow-sm">
                        ✅ ACTIVE & CLEARED
                    </span>
                @elseif($driver->status === 'suspended')
                    <span class="bg-yellow-200 text-yellow-800 px-8 pr-10 py-3 text-center rounded-full font-bold text-lg border border-yellow-500 shadow-sm">
                        ⚠️ SUSPENDED
                    </span>
                @else
                    <span class="bg-red-200 text-red-800 px-6 py-3 pr-8 rounded-full font-bold text-lg border border-red-500 shadow-sm">
                        ❌ REVOKED
                    </span>
                @endif
                <div class="mt-6 border-t border-gray-200 pt-6">
                <p class="text-sm text-gray-500 font-black uppercase tracking-widest">Assigned TODA</p>
                <p class="text-xl font-bold text-blue-600 mt-1">{{ $driver->toda->name ?? 'Unassigned' }}</p>
            </div>

@if(session('success'))
                <div class="mt-6 bg-green-50 border-l-4 border-green-500 p-4 mb-4 text-left rounded shadow-sm">
                    <p class="text-green-800 font-black text-md">Safe Travels!</p>
                    <p class="text-green-800 font-medium text-sm">{{ session('success') }}</p>
                </div>
            @endif

            @if($driver->status === 'active')
                <div class="mt-8 bg-gray-50 p-5 rounded-xl border border-gray-200 text-left">
                    <h3 class="font-bold text-gray-800 mb-1">Log My Ride</h3>
                    <p class="text-xs font-bold text-gray-500 mb-4">Secure your trip. This data is only visible to LGU Administrators.</p>
                    
                    <form action="/log-ride/{{ $driver->id }}" method="POST" class="space-y-3">
                        @csrf <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase">Your Name</label>
                            <input type="text" name="commuter_name" required class="w-full mt-1 p-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase">Contact No. (Optional)</label>
                            <input type="text" name="contact_number" class="w-full mt-1 p-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase">Destination</label>
                            <input type="text" name="destination" required placeholder="e.g. SM Angono" class="w-full mt-1 p-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        
                        <button type="submit" class="w-full bg-blue-600 text-white font-bold py-3 rounded-lg shadow hover:bg-blue-700 transition mt-2">
                            Securely Log Trip
                        </button>
                    </form>
                </div>
            @endif


            <div class="mt-6 border-t border-gray-200 pt-6">
                <p class="text-sm text-gray-500 font-bold uppercase tracking-widest mb-3">Registered Vehicle</p>
                
                @if($driver->tricycles->count() > 0)
                    @foreach($driver->tricycles as $tricycle)
                        <div class="bg-blue-50 border border-blue-100 rounded-lg p-4 mb-2 text-left">
                            <div class="flex justify-between items-center mb-1">
                                <span class="text-xs text-blue-400 font-bold uppercase">Body Number</span>
                                <span class="font-black text-blue-900 text-lg">{{ $tricycle->body_number }}</span>
                            </div>
                            <div class="flex justify-between items-center mb-1">
                                <span class="text-xs font-bold text-gray-500 uppercase">Plate Number</span>
                                <span class="font-bold text-gray-700">{{ $tricycle->plate_number }}</span>
                            </div>
                            <div class="flex justify-between items-center mt-3 pt-3 border-t border-blue-100">
                                <span class="text-xs font-bold text-gray-500 uppercase">Franchise Expiry</span>
                                <span class="font-bold {{ \Carbon\Carbon::parse($tricycle->franchise_expiry_date)->isPast() ? 'text-red-600' : 'text-green-600' }}">
                                    {{ \Carbon\Carbon::parse($tricycle->franchise_expiry_date)->format('M d, Y') }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                @else
                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-4 text-center">
                        <p class="text-sm font-bold text-gray-400">No Vehicle Assigned</p>
                    </div>
                @endif
            </div>

            <div class="mt-8 mb-4">
            </div>
        </div>
        
        <div class="bg-gray-50 p-4 font-black text-center text-sm text-gray-400">
            Scanned on {{ now()->format('M d, Y h:i A') }}
        </div>
    </div>
<script>
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/sw.js')
                    .then(reg => console.log('Service Worker Registered!', reg))
                    .catch(err => console.error('Service Worker Registration Failed', err));
            });
        }
    </script>
</body>
</html>
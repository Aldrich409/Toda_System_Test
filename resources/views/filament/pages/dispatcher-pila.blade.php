<x-filament-panels::page>

    <div class="mb-6 bg-white p-6 rounded-xl shadow-sm border border-gray-200">
        <h3 class="font-bold text-gray-700 mb-2">Scan Driver ID</h3>
        <form wire:submit="processScan">
            <input 
                type="text" 
                wire:model="scanned_code" 
                autofocus 
                placeholder="Click here and scan the QR code..."
                class="w-full text-xl p-4 rounded-lg border-2 border-blue-300 focus:ring-blue-500 focus:border-blue-500 transition-colors"
            >
        </form>
        <p class="text-xs text-gray-400 mt-2">Make sure your cursor is blinking in the box before scanning.</p>
    </div>

    <div class="space-y-4">
        @foreach($this->queue as $index => $item)
            <div class="bg-white p-4 rounded-xl shadow-sm flex justify-between items-center border-l-8 border-blue-600">
                <div class="flex items-center gap-4">
                    <div class="bg-blue-100 text-blue-800 font-black text-3xl h-14 w-14 flex items-center justify-center rounded-lg">
                        {{ $index + 1 }}
                    </div>
                    
                    <div>
                        <h2 class="text-xl font-bold text-gray-800">{{ $item->driver->first_name }} {{ $item->driver->last_name }}</h2>
                        <div class="text-sm text-gray-500 flex gap-3 mt-1">
                            <span class="bg-gray-100 px-2 py-1 rounded">Body No: <span class="font-bold text-gray-700">{{ $item->driver->tricycles->first()?->body_number ?? 'No Vehicle' }}</span></span>
                            <span class="bg-gray-100 px-2 py-1 rounded">Since: {{ \Carbon\Carbon::parse($item->queued_at)->format('h:i A') }}</span>
                        </div>
                    </div>
                </div>

                <button 
                    wire:click="depart({{ $item->id }})" 
                    class="bg-green-500 text-white px-8 py-3 rounded-lg font-bold text-lg hover:bg-green-600 shadow-md transition-all active:scale-95"
                >
                    DEPART
                </button>
            </div>
        @endforeach

        @if($this->queue->isEmpty())
            <div class="text-center p-12 bg-gray-50 rounded-xl border border-dashed border-gray-300 text-gray-500">
                <svg class="mx-auto h-12 w-12 text-gray-400 mb-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 14v6m-3-3h6M6 10h2a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v2a2 2 0 002 2zm10 0h2a2 2 0 002-2V6a2 2 0 00-2-2h-2a2 2 0 00-2 2v2a2 2 0 002 2zM6 20h2a2 2 0 002-2v-2a2 2 0 00-2-2H6a2 2 0 00-2 2v2a2 2 0 002 2z" />
                </svg>
                <h3 class="font-bold text-lg text-gray-700">The Terminal is Empty</h3>
                <p>Scan a driver's LGU ID to add them to the queue.</p>
            </div>
        @endif
    </div>

</x-filament-panels::page>
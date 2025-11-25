<div class="min-h-screen bg-black text-green-500 font-mono p-6">
    <div class="grid grid-cols-4 gap-4 border-b border-green-800 pb-4 mb-4">
        <div>HULL: {{ $ship->hull }}%</div>
        <div>ENERGY: {{ $ship->energy }}</div>
        <div>TURNS: {{ $ship->turns }}</div>
        <div>CREDITS: {{ number_format($ship->credits) }}</div>
    </div>

    <div class="grid grid-cols-12 gap-6">
        <div class="col-span-3 border border-green-900 p-4">
            <h3 class="font-bold mb-2">NAV COMPUTER</h3>
            @if(count($links) > 0)
                @foreach($links as $link)
                    <button wire:click="move({{ $link->id }})" class="block w-full text-left hover:bg-green-900 py-1 px-2 text-sm">
                        >> {{ $link->name }} (ID: {{ $link->id }})
                    </button>
                @endforeach
            @else
                <div class="text-red-500">NO WARP LINKS</div>
            @endif
        </div>

        <div class="col-span-6 border border-green-900 p-4 text-center">
            <h1 class="text-4xl text-white mb-2">{{ $sector->name }}</h1>
            <div class="text-xs text-gray-500">SECTOR ID: {{ $sector->id }} | ZONE: {{ strtoupper($sector->zone_type) }}</div>
            
            <div class="mt-8 text-left bg-gray-900 p-2 h-48 overflow-y-auto border border-green-800">
                <div class="text-xs font-bold text-green-300 border-b border-gray-700 mb-1">L.R.S. SENSORS</div>
                @foreach($log as $msg)
                    <div class="text-xs py-1 border-b border-gray-800">> {{ $msg }}</div>
                @endforeach
            </div>
        </div>

        <div class="col-span-3 border border-green-900 p-4">
            <h3 class="font-bold mb-2">COMMODITIES</h3>
            @if($port)
                <div class="text-xs text-blue-400 mb-2">{{ $port->name }}</div>
                @foreach($port->commodities as $type => $data)
                    <div class="mb-4 border-b border-green-900 pb-2">
                        <div class="flex justify-between">
                            <span class="uppercase">{{ $type }}</span>
                            <span>{{ $data['stock'] }} units</span>
                        </div>
                        <div class="text-xs text-yellow-500">Price: {{ \App\Services\EconomyService::calculatePrice($data) }}cr</div>
                        <div class="flex mt-1 gap-1">
                            <input type="number" wire:model="tradeInputs.{{ $type }}" class="w-12 bg-black border border-green-700 text-xs p-1" placeholder="0">
                            <button wire:click="trade('{{ $type }}', 'buy')" class="bg-green-800 hover:bg-green-700 px-2 text-xs">BUY</button>
                            <button wire:click="trade('{{ $type }}', 'sell')" class="bg-red-900 hover:bg-red-800 px-2 text-xs">SELL</button>
                        </div>
                        <div class="text-xs text-gray-500 mt-1">Cargo: {{ $ship->cargo[$type] ?? 0 }}</div>
                    </div>
                @endforeach
            @else
                <div class="text-gray-500">No port detected in this sector.</div>
            @endif
        </div>
    </div>
</div>
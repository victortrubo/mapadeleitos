<!DOCTYPE html>
<html>
<head>
    <title>Debug Network</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <h1 class="text-2xl font-bold mb-4">Debug Network Dashboard</h1>
    
    <div class="mb-8">
        <h2 class="text-lg font-semibold">Network Stats Count: {{ $networkStats->count() }}</h2>
    </div>

    @foreach($networkStats as $networkData)
        @php 
            $network = $networkData['network'];
            $stats = $networkData['stats'];
        @endphp
        
        <div class="bg-white rounded-lg p-6 mb-6">
            <h2 class="text-xl font-bold">{{ $network->name }}</h2>
            <p>Code: {{ $network->code }}</p>
            <p>Units Count: {{ $network->units->count() }}</p>
            <p>Stats: {{ json_encode($stats) }}</p>
            
            <div class="mt-4">
                <h3 class="font-semibold">Units:</h3>
                @if($network->units->count() > 0)
                    @foreach($network->units as $unit)
                        <div class="ml-4 p-2 bg-gray-50 rounded mb-2">
                            <p><strong>{{ $unit->name }}</strong> ({{ $unit->code }})</p>
                            <p>Active: {{ $unit->active ? 'Yes' : 'No' }}</p>
                            <p>Primary Color: {{ $unit->primary_color ?? 'N/A' }}</p>
                        </div>
                    @endforeach
                @else
                    <p class="ml-4 text-gray-500">No units found</p>
                @endif
            </div>
        </div>
    @endforeach
</body>
</html>
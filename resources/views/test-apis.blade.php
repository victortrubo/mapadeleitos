<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Teste de APIs</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <div class="max-w-4xl mx-auto bg-white p-6 rounded-lg shadow">
        <h1 class="text-2xl font-bold mb-6">Teste de APIs - Pendências e Transfer Destinations</h1>
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Transfer Destinations Test -->
            <div class="border p-4 rounded">
                <h2 class="text-lg font-semibold mb-4">Transfer Destinations</h2>
                <button id="test-transfer" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                    Testar API
                </button>
                <div id="transfer-results" class="mt-4 p-3 bg-gray-50 rounded text-sm"></div>
                
                <h3 class="font-semibold mt-4 mb-2">Dropdown Test:</h3>
                <select id="transfer_destination" class="w-full p-2 border rounded">
                    <option value="">Carregando...</option>
                </select>
            </div>
            
            <!-- Pendency Types Test -->
            <div class="border p-4 rounded">
                <h2 class="text-lg font-semibold mb-4">Pendency Types</h2>
                <input type="text" id="pendency-search" placeholder="Digite para buscar pendências..." 
                       class="w-full p-2 border rounded mb-2">
                <button id="test-pendency" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">
                    Testar API
                </button>
                <div id="pendency-results" class="mt-4 p-3 bg-gray-50 rounded text-sm"></div>
                
                <div id="autocomplete-dropdown" class="hidden absolute bg-white border border-gray-300 rounded-md shadow-lg max-h-64 overflow-y-auto z-10 w-full">
                </div>
            </div>
        </div>
    </div>

    <script>
        console.log('=== TEST PAGE: Starting API tests...');
        
        // Test Transfer Destinations
        document.getElementById('test-transfer').addEventListener('click', function() {
            console.log('=== TEST: Testing transfer destinations...');
            const resultsDiv = document.getElementById('transfer-results');
            resultsDiv.innerHTML = 'Testando...';
            
            fetch('/api/transfer-destinations/search', {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                credentials: 'same-origin'
            })
            .then(response => {
                console.log('=== TEST: Transfer response:', response.status);
                return response.json();
            })
            .then(result => {
                console.log('=== TEST: Transfer result:', result);
                resultsDiv.innerHTML = `
                    <strong>Status:</strong> Sucesso<br>
                    <strong>Resultados:</strong> ${result.length || 0}<br>
                    <strong>Dados:</strong><br>
                    <pre style="white-space: pre-wrap;">${JSON.stringify(result, null, 2)}</pre>
                `;
                
                // Populate dropdown
                const select = document.getElementById('transfer_destination');
                select.innerHTML = '<option value="">Selecione...</option>';
                result.forEach(dest => {
                    const option = document.createElement('option');
                    option.value = dest.id;
                    option.textContent = dest.full_display || dest.name;
                    select.appendChild(option);
                });
            })
            .catch(error => {
                console.error('=== TEST: Transfer error:', error);
                resultsDiv.innerHTML = `<strong>Erro:</strong> ${error.message}`;
            });
        });
        
        // Test Pendency Types
        document.getElementById('test-pendency').addEventListener('click', function() {
            console.log('=== TEST: Testing pendency types...');
            const resultsDiv = document.getElementById('pendency-results');
            const query = document.getElementById('pendency-search').value || 'Aguardando';
            resultsDiv.innerHTML = 'Testando...';
            
            fetch(`/api/pendency-types/search?query=${encodeURIComponent(query)}`, {
                method: 'GET',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                credentials: 'same-origin'
            })
            .then(response => {
                console.log('=== TEST: Pendency response:', response.status);
                return response.json();
            })
            .then(result => {
                console.log('=== TEST: Pendency result:', result);
                const data = result.data || result;
                resultsDiv.innerHTML = `
                    <strong>Status:</strong> Sucesso<br>
                    <strong>Query:</strong> ${query}<br>
                    <strong>Resultados:</strong> ${data.length || 0}<br>
                    <strong>Dados:</strong><br>
                    <pre style="white-space: pre-wrap;">${JSON.stringify(data, null, 2)}</pre>
                `;
            })
            .catch(error => {
                console.error('=== TEST: Pendency error:', error);
                resultsDiv.innerHTML = `<strong>Erro:</strong> ${error.message}`;
            });
        });
        
        // Auto-test on page load
        setTimeout(() => {
            document.getElementById('test-transfer').click();
            setTimeout(() => {
                document.getElementById('test-pendency').click();
            }, 1000);
        }, 500);
    </script>
</body>
</html>
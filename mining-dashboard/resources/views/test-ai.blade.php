<!DOCTYPE html>
<html>
<head>
    <title>AI Prediction Test</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; background: #f5f5f5; }
        .container { max-width: 800px; margin: 0 auto; background: white; padding: 20px; border-radius: 10px; }
        button { background: #007bff; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; }
        pre { background: #f8f9fa; padding: 15px; border-radius: 5px; overflow-x: auto; margin-top: 20px; }
        .loading { color: #666; margin-top: 10px; display: none; }
    </style>
</head>
<body>
    <div class="container">
        <h1>🏭 Mining Safety AI Prediction Test</h1>
        <button onclick="testAPI()">Test Prediction</button>
        <div class="loading" id="loading">Loading...</div>
        <h3>Response:</h3>
        <pre id="result">Click the button to see the result...</pre>
    </div>

    <script>
        async function testAPI() {
            const loading = document.getElementById('loading');
            const resultDiv = document.getElementById('result');
            
            loading.style.display = 'block';
            resultDiv.textContent = 'Waiting for response...';
            
            const data = {
                temperature: 25.5,
                humidity: 65.2,
                methane: 0.05,
                h2s: 2.1,
                co: 0.3,
                co2: 0.8,
                pressure: 101.3
            };

            try {
                const response = await fetch('/ai/predict', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify(data)
                });

                const result = await response.json();
                resultDiv.textContent = JSON.stringify(result, null, 2);
            } catch (error) {
                resultDiv.textContent = 'Error: ' + error.message;
            } finally {
                loading.style.display = 'none';
            }
        }
    </script>
</body>
</html>
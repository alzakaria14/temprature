# CPU Temperature JSON Endpoint (LibreHardwareMonitor)

This PHP script acts as a small JSON API that fetches hardware sensor data from **LibreHardwareMonitor** (served as JSON), then recursively scans the data tree and extracts **CPU-related sensor values**.

It returns a JSON response containing:

- API status
- CPU model (static string in the script)
- A list of CPU sensors and their values
- ISO-8601 timestamp

## Requirements

- PHP 8+ (recommended)
- LibreHardwareMonitor running locally
- LibreHardwareMonitor Web Server enabled and serving JSON at:
  `http://localhost:8085/data.json`

## How It Works

1. The script requests JSON from `http://localhost:8085/data.json`
2. The response is decoded into an array
3. A recursive function (`walk`) traverses the `Children` nodes
4. Any node that contains:
   - `Text` including the word `CPU`
   - and a `Value`
   will be collected as a sensor item:

   ```json
   { "sensor": "...", "value": "..." }

Copyright (c) 2026 Al Zakaria & Arfan Eko Fahrudin

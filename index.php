<?php

header('Content-Type: application/json');

$url = 'http://localhost:8085/data.json';
$json = @file_get_contents($url);

if ($json === false) {
    echo json_encode([
        'ok' => false,
        'error' => 'LibreHardwareMonitor is not running or the web server is not active'
    ]);
    exit;
}

$data = json_decode($json, true);

$cpuTemps = [];

function walk($node, &$result)
{
    if (!is_array($node)) return;

    if (isset($node['Text']) && str_contains($node['Text'], 'CPU') && isset($node['Value'])) {
        $result[] = [
            'sensor' => $node['Text'],
            'value' => $node['Value']
        ];
    }

    if (isset($node['Children'])) {
        foreach ($node['Children'] as $child) {
            walk($child, $result);
        }
    }
}

walk($data, $cpuTemps);

echo json_encode([
    'status' => true,
    'cpu' => 'Intel Core i5-12400F',
    'temperatures' => $cpuTemps,
    'timestamp' => date('c')
], JSON_PRETTY_PRINT);

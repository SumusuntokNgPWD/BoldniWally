<?php
require_once "MasterNode.php";
header('Content-Type: application/json');

// Get query and type from frontend
$type  = $_GET['type'] ?? 'Title'; // default to Title
$query = $_GET['query'] ?? '';

if (!$query) {
    echo json_encode([
        'results' => [],
        'stats' => ['algorithm_time_seconds' => 0]
    ]);
    exit;
}

// Initialize MasterNode (loads preprocessed JSON index)
$master = new MasterNode();

// Perform search with type
$books = $master->searchByType($query, $type);

// Extract performance and remove it from results
$perf = 0;
if (isset($books['performance'])) {
    $perf = floatval(str_replace(' ms', '', $books['performance'])) / 1000; // convert ms to seconds
    unset($books['performance']);
}

// Return JSON in expected format
echo json_encode([
    'results' => array_values($books), // numeric array
    'stats' => [
        'algorithm_time_seconds' => $perf
    ]
]);
?>

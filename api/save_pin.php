<?php
session_start();

// Check if admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    http_response_code(403);
    echo json_encode(['error' => 'Forbidden']);
    exit;
}

// Get JSON data
$input = json_decode(file_get_contents('php://input'), true);

// Read existing pins
$pinsFile = '../data/pins.json';
$pins = [];

if (file_exists($pinsFile)) {
    $pins = json_decode(file_get_contents($pinsFile), true);
}

// Add or update pin
if (empty($input['id'])) {
    // New pin
    $newId = count($pins) > 0 ? max(array_column($pins, 'id')) + 1 : 1;
    $pins[] = [
        'id' => $newId,
        'x' => floatval($input['x']),
        'y' => floatval($input['y']),
        'name' => $input['name'],
        'description' => $input['description']
    ];
} else {
    // Update existing pin
    foreach ($pins as &$pin) {
        if ($pin['id'] == $input['id']) {
            $pin['name'] = $input['name'];
            $pin['description'] = $input['description'];
            break;
        }
    }
}

// Save to file
file_put_contents($pinsFile, json_encode($pins, JSON_PRETTY_PRINT));

echo json_encode(['success' => true]);
?>

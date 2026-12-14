<?php
// Card Matching: gives a shuffled deck of 16 cards (8 pairs).
// card-matching.js calls this file, and the shuffling is done by python/shuffle_cards.py.
require_once 'includes/config.php';
header('Content-Type: application/json');

if (current_user() === null) {
    echo json_encode(['ok' => false, 'message' => 'Please log in again.']);
    exit;
}

$output = run_python('shuffle_cards.py');
$cards = explode(',', $output);

// The deck must hold exactly these 8 cards, each one twice
$names = ['apple', 'banana', 'cherry', 'grapes', 'lemon', 'peach', 'pear', 'strawberry'];
$expected = array_merge($names, $names);
$check = $cards;
sort($expected);
sort($check);

if ($check !== $expected) {
    echo json_encode(['ok' => false, 'message' => 'The cards could not be shuffled. Ask the admin to check Python.']);
    exit;
}

echo json_encode(['ok' => true, 'cards' => $cards]);

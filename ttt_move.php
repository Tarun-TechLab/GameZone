<?php
// Tic-Tac-Toe: gives the computer's move.
// tic-tac-toe.js calls  ttt_move.php?board=X---O----&level=hard
// and this file asks python/ttt_cpu.py which square to play.
require_once 'includes/config.php';
header('Content-Type: application/json');

if (current_user() === null) {
    echo json_encode(['ok' => false, 'message' => 'Please log in again.']);
    exit;
}

$board = isset($_GET['board']) ? $_GET['board'] : '';
$level = isset($_GET['level']) ? $_GET['level'] : '';

// The board must be 9 characters (X, O or -) with at least one empty square
if (!preg_match('/^[XO-]{9}$/', $board) || strpos($board, '-') === false
    || !in_array($level, ['easy', 'medium', 'hard'])) {
    echo json_encode(['ok' => false, 'message' => 'The board is not valid. Please start a new game.']);
    exit;
}

$output = run_python('ttt_cpu.py', [$board, $level]);

// Python must answer with one empty square, 0 to 8
if (!preg_match('/^[0-8]$/', $output) || $board[(int) $output] !== '-') {
    echo json_encode(['ok' => false, 'message' => 'The computer could not move. Ask the admin to check Python.']);
    exit;
}

echo json_encode(['ok' => true, 'move' => (int) $output]);

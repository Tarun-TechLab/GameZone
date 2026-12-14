<?php
// GameZone settings. Change these only if your XAMPP is set up differently.
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'gamezone_db');

// The command that runs Python 3. "python" works when Python is on the PATH.
// If Admin > Overview says Python is not working, try 'py' or the full path, e.g.
// define('PYTHON', 'C:\Users\YourName\AppData\Local\Programs\Python\Python312\python.exe');
define('PYTHON', 'python');

date_default_timezone_set('Asia/Kolkata');

// Connect to the database (database errors are shown as exceptions)
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
} catch (mysqli_sql_exception $e) {
    die('Could not connect to the database. Start MySQL in XAMPP and import database/gamezone.sql.');
}
$conn->set_charset('utf8mb4');

// Start the session (it remembers who is logged in)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/functions.php';

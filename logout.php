<?php
require_once 'includes/config.php';

// Forget everything about this login
$_SESSION = [];
session_destroy();

header('Location: index.php');
exit;

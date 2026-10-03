<?php
// Ends the login session.
require __DIR__ . '/common.php';
$_SESSION = [];
session_destroy();
send(['ok' => true]);

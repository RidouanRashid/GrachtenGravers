<?php
require __DIR__ . '/../../includes/auth.php';

start_sessie();
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    ga_naar('dashboard.php');
}
controleer_csrf();
$_SESSION = [];
session_destroy();
ga_naar('login.php');

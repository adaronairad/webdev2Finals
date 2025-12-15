<?php
require_once __DIR__ . '/../php/config.php';
require_once __DIR__ . '/../php/functions.php';

if (is_logged_in()) {
    session_destroy();
}

header('Location: pages/login.php');
exit;

<?php
require_once __DIR__ . '/functions/init.php';
session_destroy();
header('Location: /login.php');
exit;
<?php
require_once __DIR__ . '/functions/init.php';
session_destroy();
header('Location: ' . BASE_URL . '/login.php');
exit;
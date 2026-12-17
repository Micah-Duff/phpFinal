<?php
    function get_pdo() {
        // trace back to xampp using /../../../
        $config = require __DIR__ . '/../../../config/db-config.php';
        $dsn = "mysql:host={$config['host']};dbname={$config['dbname']};charset=utf8mb4";
        return new PDO($dsn, $config['user'], $config['password'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
    }

    // Function to clean any data that interacts with the database to avoid injection
    function e($text) {
        return htmlspecialchars((string)$text, ENT_QUOTES, 'UTF-8');
    }

    function format_event_date($datetime){
        return date('M j, Y g:i A', strtotime($datetime));
    }
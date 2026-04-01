<?php
require_once __DIR__ . '/../config/config.php';

header('Content-Type: application/json');

session_unset();
session_destroy();
session_start();
session_regenerate_id(true);

jsonResponse(['success' => true, 'message' => 'Logged out successfully']);

<?php
define('SITE_NAME', 'RCMS - Residential College Management System');
define('BASE_URL', 'http://localhost/rcms');
define('SESSION_TIMEOUT', 3600);
define('TIMEZONE', 'Asia/Shanghai');

date_default_timezone_set(TIMEZONE);

ini_set('session.cookie_httponly', 1);
ini_set('session.use_strict_mode', 1);
session_start();

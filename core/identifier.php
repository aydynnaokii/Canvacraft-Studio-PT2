<?php

$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https://' : 'http://';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$scriptPath = $_SERVER['SCRIPT_NAME'] ?? '/index.php';
$fileName = basename($scriptPath);
$directoryPath = str_replace($fileName, "", $scriptPath);
$baseUrl = $scheme . $host . $directoryPath;
define('BASE_URL', $baseUrl);

?>

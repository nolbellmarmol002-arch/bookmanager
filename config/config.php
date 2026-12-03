<?php
// Base URL of the project (works in a subfolder locally and in the root on InfinityFree)
$root = str_replace('\\', '/', dirname(__DIR__));
$docRoot = rtrim(str_replace('\\', '/', $_SERVER['DOCUMENT_ROOT']), '/');
define('BASE_URL', rtrim(substr($root, strlen($docRoot)), '/'));
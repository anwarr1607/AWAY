<?php
require_once __DIR__ . '/../../../config/helpers.php';
requireLogin('admin');
require_once __DIR__ . '/../../../config/config.php';
$_GET['id'] = $_GET['id'] ?? 0;
require_once __DIR__ . '/../../../views/shared/history.php';

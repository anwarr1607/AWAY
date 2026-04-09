<?php
require_once __DIR__ . '/../../config/helpers.php';
requireLogin('siswa');
require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../controllers/PembayaranController.php';
$ctrl = new PembayaranController();
$ctrl->history();

<?php
require_once __DIR__ . '/../config/config.php';
require_admin();
header('Location: ' . BASE_URL . 'admin/dashboard.php');
exit;

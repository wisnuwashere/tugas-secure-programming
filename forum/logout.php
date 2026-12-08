<?php
require_once __DIR__ . '/includes/auth.php';
require_login($pdo);
require_once __DIR__ . '/actions/doLogout.php';

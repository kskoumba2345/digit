<?php
require_once __DIR__ . '/config.php';
session_destroy();
redirect(SITE_URL . '/pages/auth/login.php');

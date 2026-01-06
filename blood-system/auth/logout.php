<?php
/**
 * User Logout
 */

require_once '../config/session.php';

// Destroy session
session_destroy();

// Redirect to login
header('Location: /blood-system/auth/login.php');
exit;


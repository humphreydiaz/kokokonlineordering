<?php
/**
 * KOKOK CHICKEN INASAL - Online Ordering System
 * Public access has been removed. All ordering is done through the Staff portal.
 */
require_once __DIR__ . '/config/config.php';

// Redirect all visitors to the staff login page
header("Location: " . SITE_URL . "/staff/login.php");
exit();
?>

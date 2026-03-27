<?php
/**
 * KOKOK CHICKEN INASAL - Customer order confirmation removed.
 * All ordering is now done through the Staff portal.
 */
require_once __DIR__ . '/config/config.php';

header("Location: " . SITE_URL . "/staff/login.php");
exit();

<?php
/**
 * Logout
 */

require_once $_SERVER['DOCUMENT_ROOT'] . '/donat-ns-bakery/includes/functions.php';

session_destroy();
redirect('/donat-ns-bakery/index.php');
?>
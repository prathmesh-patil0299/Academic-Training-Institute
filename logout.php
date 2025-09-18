<?php
// logout.php
session_start();    // resume existing session
session_destroy();  // destroy all session data
header('Location: login.php');
exit;
?>
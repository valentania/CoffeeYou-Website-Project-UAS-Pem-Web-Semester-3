<?php
session_start();
unset($_SESSION['admin_id'], $_SESSION['admin_username']);
session_destroy();
header("Location: ../admin.php?page=login");
exit;

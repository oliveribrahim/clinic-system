<?php
// auth/logout.php
session_destroy();
header("Location: /login");
exit;

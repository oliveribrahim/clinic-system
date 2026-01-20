<?php
// auth/logout.php
session_destroy();
header("Location: index.php?route=login");
exit;

<?php
// Admin logout - session khatam karke login page par bhej do
session_start();
session_destroy();
header('Location: login.php');
exit;

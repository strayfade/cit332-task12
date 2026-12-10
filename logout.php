<?php
session_start();
session_destroy();

header('Location: login.php'); // Redirects to login.php using the header
exit;

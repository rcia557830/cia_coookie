<?php
require 'config.php';
 
// Destroy the session
session_destroy();
 
// Redirect with GET message
header('Location: login.php?msg=logged_out');
exit;
 
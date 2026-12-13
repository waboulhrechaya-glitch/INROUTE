<?php

require_once "init.php";

$_SESSION = [];
session_destroy();

response(true, "Logged out successfully");
?>
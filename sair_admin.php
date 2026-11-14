<?php
session_start();

unset($_SESSION['admin_logado']);

session_destroy();

header("Location: inicio.html");
exit;
?>
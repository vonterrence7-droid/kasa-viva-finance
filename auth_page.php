<?php
if (session_status() === PHP_SESSION_NONE) session_start();

if (empty($_SESSION['kv_auth']) || $_SESSION['kv_auth'] !== true) {
    header('Location: login.php');
    exit;
}

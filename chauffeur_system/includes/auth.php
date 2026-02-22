<?php
if (session_status() === PHP_SESSION_NONE) session_start();

function isAdminLoggedIn() {
  return !empty($_SESSION['admin_id']) && !empty($_SESSION['admin_email']);
}

function requireAdmin() {
  if (!isAdminLoggedIn()) {
    header('Location: login.php');
    exit;
  }
}

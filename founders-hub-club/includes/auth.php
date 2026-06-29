<?php
session_start();
function requireRole($role) {
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== $role) {
        header('Location: /founders-hub-club/login.html');
        exit();
    }
}
function requireAdmin() {
    requireRole('admin');
}
function requireApprovedEntrepreneur() {
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'entrepreneur' || !isset($_SESSION['status']) || $_SESSION['status'] !== 'approved') {
        header('Location: /founders-hub-club/login.html');
        exit();
    }
}

<?php
// includes/auth_check.php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Enforces role restrictions for pages.
 * 
 * @param array $allowedRoles Roles allowed to view the page e.g. ['Supplier']
 */
function requireRole(array $allowedRoles) {
    // 1. Force redirect if user is not logged in
    if (!isset($_SESSION['user_id']) || empty($_SESSION['user_role'])) {
        $_SESSION['access_error'] = "You must log in to access FishChain.";
        header("Location: /fishchain/auth/login.php");
        exit();
    }

    // 2. Clean & normalize user role
    $currentRole = strtolower(trim($_SESSION['user_role']));
    $allowedLower = array_map(fn($r) => strtolower(trim($r)), $allowedRoles);

    // 3. Admin override: Always permit Admin
    if ($currentRole === 'admin') {
        return;
    }

    // 4. Verify membership in allowed roles
    if (!in_array($currentRole, $allowedLower, true)) {
        $_SESSION['access_error'] = "Access Denied! Your role (<b>" . htmlspecialchars($_SESSION['user_role']) . "</b>) does not have permission to view that module.";
        header("Location: /fishchain/dashboard.php");
        exit();
    }
}
?>
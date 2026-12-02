<?php
/**
 * مساعد المصادقة للمسؤول عبر الجلسة.
 * يجب تضمينه في أعلى كل صفحة مخصصة للمسؤول فقط.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * ترجع true إذا كان المسؤول مسجلاً للدخول.
 */
function is_admin_logged_in(): bool {
    return isset($_SESSION['admin_id']) && !empty($_SESSION['admin_id']);
}

/**
 * تُعيد التوجيه إلى login.php إذا لم يكن المستخدم مسجلاً للدخول.
 * استدعِها في أعلى كل صفحة مخصصة للمسؤول.
 */
function require_admin(): void {
    if (!is_admin_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

/**
 * تسجيل خروج المسؤول الحالي.
 */
function logout_admin(): void {
    $_SESSION = [];
    session_destroy();
    header('Location: login.php');
    exit;
}

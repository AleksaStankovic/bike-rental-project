<?php

class Session
{
    public static function start()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public static function setUser($user)
    {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['email'] = $user['email'];
        $_SESSION['role'] = $user['role'];
    }

    public static function isLoggedIn()
    {
        return isset($_SESSION['user_id']);
    }

    public static function isAdmin()
    {
        return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
    }

    public static function logout()
    {
        session_unset();
        session_destroy();
    }

    public static function requireLogin()
    {
        if (!self::isLoggedIn()) {
            header("Location: login.php");
            exit;
        }
    }

    public static function requireAdmin()
    {
        if (!self::isAdmin()) {
            header("Location: dashboard.php");
            exit;
        }
    }
}
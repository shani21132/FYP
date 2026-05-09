<?php
// session_manager.php

function secure_session_start() {
    // Set session configuration
    ini_set('session.use_only_cookies', 1);
    ini_set('session.use_strict_mode', 1);
    
    // Set session cookie parameters
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'domain' => '',
        'secure' => false, // Set to true in production with HTTPS
        'httponly' => true,
        'samesite' => 'Strict'
    ]);
    
    session_start();
    
    // Regenerate session ID to prevent fixation
    if (!isset($_SESSION['initiated'])) {
        session_regenerate_id(true);
        $_SESSION['initiated'] = true;
    }
}

function check_session_expiration() {
    $timeout_duration = 1800; // 30 minutes
    
    if (isset($_SESSION['LAST_ACTIVITY']) && 
        (time() - $_SESSION['LAST_ACTIVITY']) > $timeout_duration) {
        
        session_unset();
        session_destroy();
        header("Location: login.php?session=expired");
        exit();
    }
    
    $_SESSION['LAST_ACTIVITY'] = time();
}

function init_session_security() {
    if (!isset($_SESSION['IPaddress'])) {
        $_SESSION['IPaddress'] = $_SERVER['REMOTE_ADDR'];
    }
    
    if (!isset($_SESSION['userAgent'])) {
        $_SESSION['userAgent'] = $_SERVER['HTTP_USER_AGENT'];
    }
}

function check_session_security() {
    if (!isset($_SESSION['IPaddress']) || !isset($_SESSION['userAgent'])) {
        return false;
    }
    
    if ($_SESSION['IPaddress'] != $_SERVER['REMOTE_ADDR']) {
        return false;
    }
    
    if ($_SESSION['userAgent'] != $_SERVER['HTTP_USER_AGENT']) {
        return false;
    }
    
    return true;
}
?>
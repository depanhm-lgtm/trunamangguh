<?php

/**
 * Router script for PHP built-in server
 * Handles all requests through CodeIgniter's front controller
 */

// If the request is for a real file or directory, serve it directly
if (is_file($_SERVER['DOCUMENT_ROOT'] . $_SERVER['REQUEST_URI'])) {
    return false;
}

// Otherwise, route through index.php
$_SERVER['SCRIPT_NAME'] = '/index.php';
include $_SERVER['DOCUMENT_ROOT'] . '/index.php';

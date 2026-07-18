<?php
// Dashboard proxy - serves dashboard.html and results data via PHP server
// This avoids file:// caching issues and cross-origin script loading problems

header('Cache-Control: no-cache, no-store, must-revalidate');
header('Pragma: no-cache');
header('Expires: 0');

$action = isset($_GET['action']) ? $_GET['action'] : 'dashboard';

if ($action === 'results') {
    // Serve results data (JS or JSON based on Accept header)
    $accept = isset($_SERVER['HTTP_ACCEPT']) ? $_SERVER['HTTP_ACCEPT'] : '';
    
    if (strpos($accept, 'application/json') !== false) {
        header('Content-Type: application/json');
        $json_file = __DIR__ . '/../../db/results.json';
        if (file_exists($json_file)) {
            readfile($json_file);
        } else {
            echo '[]';
        }
    } else {
        header('Content-Type: application/javascript');
        $js_file = __DIR__ . '/../../db/results.js';
        if (file_exists($js_file)) {
            readfile($js_file);
        } else {
            echo 'var seeker_results = [];';
        }
    }
} elseif ($action === 'image') {
    $img_sid = isset($_GET['sid']) ? preg_replace('/[^a-zA-Z0-9_\-]/', '', $_GET['sid']) : '';
    if ($img_sid) {
        $img_file = __DIR__ . '/../../db/captures/' . $img_sid . '.jpg';
        if (file_exists($img_file)) {
            header('Content-Type: image/jpeg');
            readfile($img_file);
            exit;
        }
    }
    http_response_code(404);
    exit;
} else {
    // Serve dashboard HTML
    header('Content-Type: text/html; charset=UTF-8');
    $dashboard = __DIR__ . '/../../dashboard.html';
    if (file_exists($dashboard)) {
        readfile($dashboard);
    } else {
        http_response_code(404);
        echo '<h1>dashboard.html not found</h1>';
    }
}

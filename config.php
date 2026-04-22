<?php
session_start();

$host = "localhost";
$dbname = "campus_print_hub";
$dbuser = "root";
$dbpass = "";

$conn = new mysqli($host, $dbuser, $dbpass, $dbname);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

function clean_input($data) {
    return htmlspecialchars(trim($data), ENT_QUOTES, 'UTF-8');
}

function is_logged_in() {
    return isset($_SESSION['user_id']);
}

function is_admin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function redirect($page) {
    header("Location: $page");
    exit();
}

function get_status_class($status) {
    switch ($status) {
        case 'Pending':
            return 'status-pending';
        case 'Ready to Collect':
            return 'status-ready';
        case 'Rejected':
            return 'status-rejected';
        default:
            return 'status-pending';
    }
}
?>
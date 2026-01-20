<?php
function is_logged_in() {
    return isset($_SESSION['user']);
}

function is_patient() {
    return is_logged_in() && $_SESSION['user']['role'] === 'patient';
}

function is_doctor() {
    return is_logged_in() && $_SESSION['user']['role'] === 'doctor';
}

function redirect_if_not_logged_in() {
    if (!is_logged_in()) {
        header("Location: login.php");
        exit();
    }
}

function format_datetime($datetime) {
    return date("d M Y, h:i A", strtotime($datetime));
}
?>

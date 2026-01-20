<?php
session_start();
include("includes/db.php");

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'doctor') {
    // Only doctors can cancel appointments
    header("Location: login.php");
    exit();
}

$doctor_id = $_SESSION['user']['id'];

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $appointment_id = (int) $_GET['id'];

    // Ensure the appointment belongs to the logged-in doctor
    $sql_check = "SELECT * FROM appointments WHERE id = ? AND doctor_id = ?";
    $stmt_check = $conn->prepare($sql_check);
    $stmt_check->bind_param("ii", $appointment_id, $doctor_id);
    $stmt_check->execute();
    $result = $stmt_check->get_result();

    if ($result->num_rows > 0) {
        $sql = "UPDATE appointments SET status = 'Cancelled' WHERE id = ?";
        $stmt = $conn->prepare($sql);

        if ($stmt) {
            $stmt->bind_param("i", $appointment_id);
            if ($stmt->execute()) {
                $_SESSION['message'] = "Appointment cancelled successfully.";
            } else {
                $_SESSION['error'] = "Error cancelling appointment.";
            }
            $stmt->close();
        } else {
            $_SESSION['error'] = "Failed to prepare SQL: " . $conn->error;
        }
    } else {
        $_SESSION['error'] = "Invalid appointment or unauthorized access.";
    }

    $stmt_check->close();
    $conn->close();
    header("Location: view_appointments.php");
    exit();
} else {
    $_SESSION['error'] = "Invalid appointment ID.";
    header("Location: view_appointments.php");
    exit();
}
?>

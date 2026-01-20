<?php
$conn = new mysqli("localhost", "root", "", "appointment_system");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get tomorrow's appointments
$tomorrow = date('Y-m-d', strtotime('+1 day'));

$sql = "SELECT a.id, a.appointment_date, a.appointment_time, p.email, p.name, d.name AS doctor_name 
        FROM appointments a
        JOIN patients p ON a.patient_id = p.id
        JOIN doctors d ON a.doctor_id = d.id
        WHERE a.appointment_date = '$tomorrow' AND a.status = 'Confirmed'";

$result = $conn->query($sql);

while($row = $result->fetch_assoc()) {
    $to = $row['email'];
    $subject = "Appointment Reminder";
    $message = "Dear " . $row['name'] . ",\n\nThis is a reminder for your appointment with Dr. " . $row['doctor_name'] . " on " . $row['appointment_date'] . " at " . $row['appointment_time'] . ".\n\nRegards,\nHospital Team";

    // Use mail() or PHPMailer here
    mail($to, $subject, $message); // For simple cases
}

$conn->close();
?>

<?php
require_once 'vendor/autoload.php';
include 'includes/db.php';  // Your DB connection

use Twilio\Rest\Client;

// Twilio credentials
$sid = 'AC5b761dbfc62b9bc8cfd4c0665ec4007f';
$token = 'f33a6fdced6fd332f3e647f6dd37d0f4';
$twilioNumber = '+19035737497';

$client = new Client($sid, $token);

// Fetch all patients' phone numbers
$result = $conn->query("SELECT phone_number FROM users WHERE role = 'patient'");

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $phone = $row['phone_number'];
        try {
            $message = $client->messages->create(
                $phone,
                [
                    'from' => $twilioNumber,
                    'body' => 'Hello! This is a notification SMS for all patients.'
                ]
            );
            echo "SMS sent to $phone. SID: " . $message->sid . "<br>";
        } catch (Exception $e) {
            echo "Failed to send SMS to $phone: " . $e->getMessage() . "<br>";
        }
    }
} else {
    echo "No patients found.";
}
?>


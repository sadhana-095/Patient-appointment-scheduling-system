<?php
include 'includes/db.php';
include 'includes/header.php';
// ... your session start and user checks above ...

// Twilio credentials and client
require_once 'vendor/autoload.php'; // Make sure this is near the top of your PHP file
use Twilio\Rest\Client;

$sid = 'AC5b761dbfc62b9bc8cfd4c0665ec4007f';
$token = 'f33a6fdced6fd332f3e647f6dd37d0f4';
$twilioNumber = '+19035737497';

$client = new Client($sid, $token);

if (isset($_POST['schedule'])) {
    $schedule_id = $_POST['schedule_id'];
    $patient_id = $_SESSION['user']['id'];

    $stmt = $conn->prepare("SELECT * FROM doctor_schedule WHERE id = ?");
    $stmt->bind_param("i", $schedule_id);
    $stmt->execute();
    $schedule = $stmt->get_result()->fetch_assoc();
    $doctor_id = $schedule['doctor_id'];

    $stmt = $conn->prepare("INSERT INTO appointments (patient_id, doctor_id, schedule_id) VALUES (?, ?, ?)");
    $stmt->bind_param("iii", $patient_id, $doctor_id, $schedule_id);

    if ($stmt->execute()) {
        $stmt = $conn->prepare("UPDATE doctor_schedule SET is_booked = 1 WHERE id = ?");
        $stmt->bind_param("i", $schedule_id);
        $stmt->execute();

        $stmt = $conn->prepare("SELECT name, phone_number FROM users WHERE id = ?");
        $stmt->bind_param("i", $patient_id);
        $stmt->execute();
        $patient = $stmt->get_result()->fetch_assoc();

        $stmt = $conn->prepare("SELECT name FROM users WHERE id = ?");
        $stmt->bind_param("i", $doctor_id);
        $stmt->execute();
        $doctor = $stmt->get_result()->fetch_assoc();

        $smsBody = "Hello " . $patient['name'] . ", your appointment with Dr. " . $doctor['name'] .
            " on " . $schedule['date'] . " at " . $schedule['time_slot'] . " has been successfully booked.";

        try {
            $client->messages->create(
                $patient['phone_number'],
                [
                    'from' => $twilioNumber,
                    'body' => $smsBody
                ]
            );
            echo "<div class='alert alert-success animated-message text-center'>Appointment Scheduled! SMS notification sent.</div>";
        } catch (Exception $e) {
            echo "<div class='alert alert-warning animated-message text-center'>Appointment scheduled but SMS failed: " . htmlspecialchars($e->getMessage()) . "</div>";
        }
    } else {
        echo "<div class='alert alert-danger animated-message text-center'>There was an error scheduling your appointment. Please try again.</div>";
    }
}

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if the user is a patient
if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'patient') {
    header("Location: dashboard.php");
    exit();
}

// Fetch doctors and available schedules
$doctors = $conn->query("SELECT * FROM users WHERE role='doctor'");
$schedules = $conn->query("SELECT ds.*, u.name FROM doctor_schedule ds JOIN users u ON ds.doctor_id = u.id WHERE is_booked = 0");

// Handle form submission for scheduling
if (isset($_POST['schedule'])) {
    $schedule_id = $_POST['schedule_id'];
    $patient_id = $_SESSION['user']['id'];

    // Use prepared statement to fetch schedule details
    $stmt = $conn->prepare("SELECT * FROM doctor_schedule WHERE id = ?");
    $stmt->bind_param("i", $schedule_id);
    $stmt->execute();
    $schedule = $stmt->get_result()->fetch_assoc();
    $doctor_id = $schedule['doctor_id'];

    // Insert the appointment into the database
    $stmt = $conn->prepare("INSERT INTO appointments (patient_id, doctor_id, schedule_id) VALUES (?, ?, ?)");
    $stmt->bind_param("iii", $patient_id, $doctor_id, $schedule_id);
    if ($stmt->execute()) {
        // Mark the schedule as booked
        $stmt = $conn->prepare("UPDATE doctor_schedule SET is_booked = 1 WHERE id = ?");
        $stmt->bind_param("i", $schedule_id);
        $stmt->execute();

        // Display success message
        echo "<div class='alert alert-success animated-message text-center'>Appointment Scheduled!</div>";
    } else {
        // Display error message if query fails
        echo "<div class='alert alert-danger animated-message text-center'>There was an error scheduling your appointment. Please try again.</div>";
    }
}
?>

<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');

body {
    font-family: 'Poppins', sans-serif;
    background: url('https://static.vecteezy.com/system/resources/previews/002/952/463/non_2x/doctor-holding-touching-hands-asian-senior-or-elderly-old-lady-woman-patient-with-love-care-helping-encourage-and-empathy-at-nursing-hospital-ward-healthy-strong-medical-concept-free-photo.jpg') no-repeat center center fixed;
    background-size: cover;
    margin: 0;
    color: #cde7f0;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    overflow-x: hidden;
}

/* Glassmorphic card container with navy-blue tone */
.main-container {
    background: rgba(10, 25, 45, 0.85);
    backdrop-filter: blur(20px);
    -webkit-backdrop-filter: blur(20px);
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0, 60, 100, 0.7);
    padding: 40px 50px;
    max-width: 700px; /* increased width */
    width: 100%;
    animation: fadeInUp 1s ease forwards;
    position: relative;
}

/* Floating appointment icon with cyan glow */
.appointment-icon {
    display: block;
    margin: 0 auto 30px;
    width: 100px;
    animation: floatIcon 4s ease-in-out infinite;
    filter: drop-shadow(0 0 12px #0ff);
}

/* Smooth fade in + slide up */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes floatIcon {
    0%, 100% {
        transform: translateY(0);
    }
    50% {
        transform: translateY(-20px);
    }
}

h3 {
    text-align: center;
    margin-bottom: 30px;
    font-weight: 700;
    letter-spacing: 2px;
    text-transform: uppercase;
    color: #ff9a3c;  /* warm orange */
}

label {
    display: block;
    font-weight: 600;
    font-size: 16px;
    margin-bottom: 10px;
    color: #f3d2a1; /* soft peach */
}

select.form-control {
    width: 100%;
    min-height: 60px;          /* taller */
    padding: 15px 50px 15px 20px; /* padding for text and arrow */
    font-size: 18px;           /* bigger font */
    color: #ff8c00;            /* dark orange */
    background: rgba(0, 0, 0, 0.25);
    border: 2px solid #ff8c00;
    border-radius: 14px;
    cursor: pointer;
    appearance: none;
    -webkit-appearance: none;
    -moz-appearance: none;
    background-image: url('data:image/svg+xml;utf8,<svg fill="%23ff8c00" height="24" viewBox="0 0 24 24" width="24" xmlns="http://www.w3.org/2000/svg"><path d="M7 10l5 5 5-5z"/></svg>');
    background-repeat: no-repeat;
    background-position: right 18px center;
    background-size: 20px 20px;
    outline: none;
    box-shadow: none;
    transition: all 0.3s ease;
}

select.form-control:hover,
select.form-control:focus {
    background: rgba(255, 140, 0, 0.1);
    border-color: #ff7f24;
    color: #ff7f24;
}

.btn-success {
    width: 100%;
    padding: 14px 0;
    font-size: 18px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1.5px;
    color: #fff;  /* white text */
    background: linear-gradient(135deg, #ff7f24, #ff4500);
    border: none;
    border-radius: 14px;
    cursor: pointer;
    box-shadow: none;
    transition: background 0.4s ease, transform 0.3s ease;
    position: relative;
    overflow: hidden;
}

.btn-success::before {
    content: '';
    position: absolute;
    top: -50%;
    left: -50%;
    width: 200%;
    height: 200%;
    background: rgba(255, 255, 255, 0.15);
    transform: rotate(45deg);
    transition: all 0.5s ease;
    pointer-events: none;
}

.btn-success:hover {
    background: linear-gradient(135deg, #ff8c00, #e67300);
    transform: scale(1.05);
}

.btn-success:hover::before {
    left: 100%;
    top: 100%;
}

/* Animated alert messages */
.animated-message {
    max-width: 700px;
    margin: 20px auto 0;
    padding: 14px 20px;
    border-radius: 12px;
    font-weight: 700;
    letter-spacing: 1px;
    animation: fadeInDown 0.6s ease forwards;
    box-shadow: 0 0 12px rgba(255, 140, 0, 0.4);
    z-index: 10;
    position: relative;
    color: #fff;
    text-shadow: none;
}

.alert-success {
    background: #ff7f24;
    border: 2px solid #e67300;
}

.alert-danger {
    background: #ff4d4d;
    color: #330000;
    border: 2px solid #cc0000;
    text-shadow: none;
}

@keyframes fadeInDown {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Responsive */
@media (max-width: 640px) {
    .main-container {
        padding: 30px 20px;
        margin: 20px;
    }
}
</style>

<div class="main-container">
    <img src="https://www.pngkey.com/png/detail/246-2461646_medical-appointment-icon.png" alt="Appointment Icon" class="appointment-icon">

<h3>Schedule an Appointment</h3>

<form method="post" autocomplete="off">
    <div class="form-group mb-3">
        <label for="schedule_id">Select Available Time Slot:</label>
        <select id="schedule_id" name="schedule_id" class="form-control" required>
            <option value="">-- Select --</option>
            <?php while ($row = $schedules->fetch_assoc()): ?>
                <option value="<?= htmlspecialchars($row['id']); ?>">
                    Dr. <?= htmlspecialchars($row['name']); ?> - <?= htmlspecialchars($row['date']); ?> (<?= htmlspecialchars($row['time_slot']); ?>)
                </option>
            <?php endwhile; ?>
        </select>
    </div>
    <button type="submit" name="schedule" class="btn btn-success">Book Appointment</button>
</form>

</div>

<?php include 'includes/footer.php'; ?> 
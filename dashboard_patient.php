<?php
session_start();

if (isset($_SESSION['appointment_success'])) {
    echo "<div class='alert alert-success text-center'>" . $_SESSION['appointment_success'] . "</div>";
    unset($_SESSION['appointment_success']);
}

include 'includes/db.php';
include 'includes/header.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'patient') {
    header("Location: login.php");
    exit();
}

$patient = $_SESSION['user'];
?>

<!-- Font Awesome -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

<style>
    body {
        background: url('https://i.pinimg.com/originals/b5/36/6e/b5366e76dd1d77389dc35e5dc3a6e238.jpg') no-repeat center center fixed;
        background-size: cover;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        color: #fff;
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .main-container {
        background-color: rgba(27, 156, 163, 0.67);
        padding: 40px;
        border-radius: 15px;
        text-align: center;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.6);
        width: 90%;
        max-width: 600px;
    }

    .dashboard-image {
        width: 120px;
        animation: floatImage 2.5s ease-in-out infinite;
        margin-bottom: 20px;
    }

    @keyframes floatImage {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-10px); }
    }

    h2 {
        font-size: 2rem;
        margin-bottom: 10px;
    }

    .lead {
        font-size: 1.1rem;
        color: #dcdcdc;
        margin-bottom: 25px;
    }

    .btn-group a {
        font-weight: 700;
        padding: 14px 30px;
        border-radius: 35px;
        font-size: 1.1rem;
        transition: all 0.35s cubic-bezier(.25,.8,.25,1);
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.3);
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        margin: 10px;
        text-decoration: none;
        color: #fff !important;
        position: relative;
        overflow: hidden;
        letter-spacing: 0.03em;
    }

    .btn-group a::before {
        content: "";
        position: absolute;
        top: 0; left: -75%;
        width: 50%;
        height: 100%;
        background: rgba(255,255,255,0.3);
        transform: skewX(-20deg);
        transition: left 0.5s ease;
        z-index: 1;
        border-radius: 35px;
    }

    .btn-group a:hover::before {
        left: 125%;
    }

    /* Button Variants */
    .btn-appointment {
        background: linear-gradient(135deg, #28a745, #218838);
        box-shadow: 0 8px 20px rgba(33, 136, 56, 0.7);
    }

    .btn-appointment:hover {
        background: linear-gradient(135deg, #218838, #1c7430);
        transform: translateY(-5px);
    }

    .btn-myappointments {
        background: linear-gradient(135deg, #17a2b8, #117a8b);
        box-shadow: 0 8px 20px rgba(17, 122, 139, 0.7);
    }

    .btn-myappointments:hover {
        background: linear-gradient(135deg, #117a8b, #0b5262);
        transform: translateY(-5px);
    }

    .btn-logout {
        background: linear-gradient(135deg, #dc3545, #a71d2a);
        box-shadow: 0 8px 20px rgba(167, 29, 42, 0.7);
    }

    .btn-logout:hover {
        background: linear-gradient(135deg, #a71d2a, #780f1b);
        transform: translateY(-5px);
    }

    @media (max-width: 576px) {
        .btn-group {
            flex-direction: column;
        }

        .btn-group a {
            width: 100%;
            justify-content: center;
        }
    }
</style>

<div class="main-container">
    <img src="https://www.pngkey.com/png/full/100-1007126_patient-persona-doctor-and-patient-animated.png"
         alt="Doctor and Patient"
         class="dashboard-image">

    <h2>Welcome <?= htmlspecialchars($patient['name']); ?>!</h2>
    <p class="lead">This is your patient dashboard.</p>

    <div class="btn-group d-flex flex-wrap justify-content-center">
        <a href="schedule_appointment.php" class="btn-appointment">
            <i class="fas fa-calendar-plus"></i> Schedule Appointment
        </a>
        <a href="view_appointments.php" class="btn-myappointments">
            <i class="fas fa-notes-medical"></i> My Appointments
        </a>
        <a href="logout.php" class="btn-logout">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    </div>
</div>

<?php include 'includes/footer.php'; ?>

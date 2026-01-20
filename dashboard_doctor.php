<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'includes/db.php';
include 'includes/header.php';

if (!isset($_SESSION['user']) || $_SESSION['user']['role'] != 'doctor') {
    header("Location: login.php");
    exit();
}

$doctor = $_SESSION['user'];
?>

<!-- Font Awesome for icons -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

<style>
    body {
        margin: 0;
        padding: 0;
        background: url('https://wallpapercave.com/wp/wp2655106.jpg') no-repeat center center fixed;
        background-size: cover;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        color: #fff;
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
    }

    .dashboard-container {
        background: rgba(124, 126, 247, 0.77);
        padding: 50px;
        border-radius: 20px;
        text-align: center;
        max-width: 600px;
        width: 90%;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.6);
        user-select: none;
    }

    .dashboard-logo {
        width: 90px;
        margin-bottom: 25px;
        animation: floatLogo 2.5s ease-in-out infinite;
        user-select: none;
    }

    @keyframes floatLogo {
        0%, 100% {
            transform: translateY(0);
        }
        50% {
            transform: translateY(-8px);
        }
    }

    h2 {
        font-size: 2rem;
        margin-bottom: 10px;
    }

    .lead {
        font-size: 1.1rem;
        margin-bottom: 30px;
        color: #e0e0e0;
    }

    .dashboard-links {
        display: flex;
        justify-content: center;
        flex-wrap: wrap;
        gap: 15px;
    }

    /* Button styles with gradients and shine effect */
    .dashboard-links a {
        font-weight: 700;
        padding: 14px 34px;
        border-radius: 35px;
        font-size: 1.1rem;
        transition: all 0.35s cubic-bezier(.25,.8,.25,1);
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.3);
        border: none;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        gap: 12px;
        min-width: 180px;
        user-select: none;
        text-align: center;
        text-decoration: none;
        color: #fff !important;
        letter-spacing: 0.04em;
        position: relative;
        overflow: hidden;
    }

    .dashboard-links a::before {
        content: "";
        position: absolute;
        top: 0; left: -75%;
        width: 50%;
        height: 100%;
        background: rgba(225, 225, 225, 0.3);
        transform: skewX(-20deg);
        transition: left 0.5s ease;
        pointer-events: none;
        z-index: 1;
        border-radius: 35px;
    }

    .dashboard-links a:hover::before,
    .dashboard-links a:focus::before {
        left: 125%;
    }

    /* Color variations */
    .btn-schedule {
        background: linear-gradient(135deg, #ffc107, #e0a800);
        box-shadow: 0 8px 22px rgba(224, 168, 0, 0.7);
        color: #000;
    }

    .btn-schedule:hover, .btn-schedule:focus {
        background: linear-gradient(135deg, #e0a800, #b88600);
        box-shadow: 0 10px 28px rgba(184, 134, 0, 0.9);
        transform: translateY(-5px);
        outline: none;
        color: #000 !important;
        z-index: 2;
    }

    .btn-appointments {
        background: linear-gradient(135deg, #17a2b8, #117a8b);
        box-shadow: 0 8px 22px rgba(17, 122, 139, 0.7);
    }

    .btn-appointments:hover, .btn-appointments:focus {
        background: linear-gradient(135deg, #117a8b, #0b5262);
        box-shadow: 0 10px 28px rgba(11, 82, 98, 0.9);
        transform: translateY(-5px);
        outline: none;
        z-index: 2;
    }

    .btn-logout {
        background: linear-gradient(135deg, #dc3545, #a71d2a);
        box-shadow: 0 8px 22px rgba(167, 29, 42, 0.7);
    }

    .btn-logout:hover, .btn-logout:focus {
        background: linear-gradient(135deg, #a71d2a, #780f1b);
        box-shadow: 0 10px 28px rgba(120, 15, 27, 0.9);
        transform: translateY(-5px);
        outline: none;
        z-index: 2;
    }

    @media (max-width: 576px) {
        .dashboard-links {
            flex-direction: column;
            align-items: center;
        }

        .dashboard-links a {
            width: 100%;
            justify-content: center;
            min-width: auto;
        }
    }
</style>

<div class="dashboard-container">

    <img src="https://www.freeiconspng.com/uploads/doctor-logo-png-photo-5.png" 
         alt="Doctor Logo" 
         class="dashboard-logo">

    <h2>Welcome Dr. <?= htmlspecialchars($doctor['name']); ?>!</h2>
    <p class="lead">This is your doctor dashboard.</p>

    <div class="dashboard-links">
        <a href="doctor_schedule.php" class="btn-schedule">
            <i class="fas fa-calendar-check"></i> Manage Schedule
        </a>
        <a href="view_appointments.php" class="btn-appointments">
            <i class="fas fa-stethoscope"></i> View Appointments
        </a>
        <a href="logout.php" class="btn-logout">
            <i class="fas fa-sign-out-alt"></i> Logout
        </a>
    </div>

</div>

<?php include 'includes/footer.php'; ?>

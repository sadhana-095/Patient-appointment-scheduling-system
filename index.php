<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Patient Appointment Scheduling System</title>

    <!-- Bootstrap & Google Fonts -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@500;700&family=Libre+Baskerville&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <style>
        body {
            background: url('https://getwallpapers.com/wallpaper/full/5/a/b/693674-top-hospital-wallpapers-1920x1080-full-hd.jpg') no-repeat center center fixed;
            background-size: cover;
            font-family: 'Quicksand', sans-serif;
            color: #fff;
            margin: 0;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .main-content {
            background-color: rgba(0, 0, 0, 0.75);
            padding: 50px;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.6);
            text-align: center;
            width: 90%;
            max-width: 750px;
            animation: fadeScale 1.2s ease-in-out;
        }

        .logo-container img {
            width: 120px;
            border-radius: 12px;
            box-shadow: 0 10px 25px rgba(255, 255, 255, 0.3);
            animation: floatLogo 3s ease-in-out infinite;
            margin-bottom: 25px;
        }

        h1 {
            font-family: 'Libre Baskerville', serif;
            font-size: 2rem;
            margin-bottom: 15px;
            animation: slideIn 1s ease;
        }

        hr {
            border-top: 2px solid #ffffff40;
            width: 60%;
            margin: 20px auto;
        }

        .btn-custom {
            padding: 12px 28px;
            font-size: 1.1rem;
            font-weight: bold;
            border-radius: 50px;
            margin: 10px;
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            position: relative;
            overflow: hidden;
            text-decoration: none;
            transition: all 0.35s ease-in-out;
        }

        .btn-custom::before {
            content: '';
            position: absolute;
            top: 0;
            left: -75%;
            width: 50%;
            height: 100%;
            background: rgba(255,255,255,0.25);
            transform: skewX(-20deg);
            transition: left 0.5s ease;
        }

        .btn-custom:hover::before {
            left: 130%;
        }

        .btn-primary-custom {
            background: linear-gradient(135deg, #1e90ff, #0066cc);
            box-shadow: 0 8px 18px rgba(30, 144, 255, 0.5);
        }

        .btn-success-custom {
            background: linear-gradient(135deg, #28a745, #1c7430);
            box-shadow: 0 8px 18px rgba(40, 167, 69, 0.5);
        }

        .btn-info-custom {
            background: linear-gradient(135deg, #17a2b8, #117a8b);
            box-shadow: 0 8px 18px rgba(23, 162, 184, 0.5);
        }

        .btn-danger-custom {
            background: linear-gradient(135deg, #dc3545, #a71d2a);
            box-shadow: 0 8px 18px rgba(220, 53, 69, 0.5);
        }

        .user-info {
            margin-top: 20px;
            font-size: 1rem;
        }

        /* Animations */
        @keyframes fadeScale {
            from { opacity: 0; transform: scale(0.9) translateY(20px); }
            to { opacity: 1; transform: scale(1) translateY(0); }
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes floatLogo {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        @media (max-width: 576px) {
            h1 {
                font-size: 1.5rem;
            }

            .btn-custom {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
</head>
<body>

<div class="main-content">
    <!-- ✅ Logo -->
    <div class="logo-container">
        <img src="https://img.freepik.com/premium-vector/hospital-logo-vector_1277164-14253.jpg" alt="Hospital Logo">
    </div>

    <h1>WELCOME TO THE PATIENT APPOINTMENT SCHEDULING SYSTEM</h1>
    <hr>

    <?php if (!isset($_SESSION['user'])): ?>
        <div class="mt-4">
            <a class="btn-custom btn-primary-custom" href="register.php">
                <i class="fas fa-user-plus"></i> Register
            </a>
            <a class="btn-custom btn-success-custom" href="login.php">
                <i class="fas fa-sign-in-alt"></i> Login
            </a>
        </div>
    <?php else: ?>
        <div class="user-info">
            <p>
                Logged in as: <strong><?= $_SESSION['user']['name']; ?></strong><br>
                Role: <?= $_SESSION['user']['role']; ?>
            </p>
            <a class="btn-custom btn-info-custom" href="dashboard.php">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
            <a class="btn-custom btn-danger-custom" href="logout.php">
                <i class="fas fa-sign-out-alt"></i> Logout
            </a>
        </div>
    <?php endif; ?>
</div>

</body>
</html>


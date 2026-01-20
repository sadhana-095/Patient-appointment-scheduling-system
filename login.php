<?php
include 'includes/db.php';
include 'includes/header.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$error = '';  // Initialize error message variable

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user'] = $user;
            if ($user['role'] === 'doctor') {
                header("Location: dashboard_doctor.php");
            } else {
                header("Location: dashboard_patient.php");
            }
            exit();
        } else {
            $error = "Invalid password.";
        }
    } else {
        $error = "User not found.";
    }
}
?>

<!-- Google Fonts & Icons -->
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

<style>
    body {
        font-family: 'Poppins', sans-serif;
        background: url('https://wallpapercave.com/wp/wp8002958.jpg') no-repeat center center fixed;
        background-size: cover;
        color: #fff;
    }

    .login-container {
        background-color: rgba(0, 0, 0, 0.65);
        padding: 40px;
        border-radius: 12px;
        max-width: 500px;
        margin: 80px auto;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.6);
    }

    h2 {
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .form-group {
        position: relative;
        margin-bottom: 30px;
    }

    .form-group input {
        width: 100%;
        padding: 14px 16px 14px 50px;
        font-size: 16px;
        background-color: rgba(255, 255, 255, 0.84);
        border: 1px solid #28a745;
        border-radius: 8px;
        color: #fff;
        transition: border 0.3s ease;
    }

    .form-group input::placeholder {
        color: #ccc;
        font-style: italic;
    }

    .form-group .icon {
        position: absolute;
        top: 50%;
        left: 16px;
        transform: translateY(-50%);
        color: #28a745;
        font-size: 20px;
        animation: float 3s ease-in-out infinite;
        pointer-events: none;
    }

    @keyframes float {
        0%, 100% { transform: translateY(-50%) translateY(0); }
        50% { transform: translateY(-50%) translateY(-6px); }
    }

    .card-body {
        background-color: rgba(105, 199, 199);
        border-radius: 10px;
    }

    .d-grid {
        display: flex;
        justify-content: center;
    }

    .btn-success {
        position: relative;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        padding: 12px 40px;
        font-size: 18px;
        font-weight: 700;
        color: #fff;
        background: linear-gradient(45deg, #145214, #1e7e34);
        border: none;
        border-radius: 8px;
        cursor: pointer;
        overflow: hidden;
        box-shadow: 0 6px 20px rgba(20, 82, 20, 0.7);
        transition: all 0.4s ease;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .btn-success::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -75%;
        width: 50%;
        height: 200%;
        background: rgba(255, 255, 255, 0.2);
        transform: skewX(-25deg);
        transition: left 0.5s ease;
    }

    .btn-success:hover::before {
        left: 125%;
    }

    .btn-success:hover {
        background: linear-gradient(45deg, #1e7e34, #145214);
        box-shadow: 0 6px 25px rgba(20, 82, 20, 0.9);
        transform: scale(1.05);
    }

    .btn-success i {
        font-size: 20px;
        transition: transform 0.3s ease;
    }

    .btn-success:hover i {
        transform: translateX(6px);
    }

    p a {
        color: #00f5ff;
        font-weight: 600;
    }

    .input-label {
        font-weight: 600;
        margin-bottom: 8px;
        color: #ffffff;
    }
</style>

<div class="login-container">
    <h2 class="text-center mb-4 text-white">Secure Login</h2>

    <form method="post" class="card card-body shadow">
        <!-- Email -->
        <label class="input-label">Email</label>
        <div class="form-group">
            <span class="icon"><i class="fas fa-envelope"></i></span>
            <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
        </div>

        <!-- Password -->
        <label class="input-label">Password</label>
        <div class="form-group">
            <span class="icon"><i class="fas fa-lock"></i></span>
            <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
        </div>

        <!-- Button -->
        <div class="d-grid">
            <button type="submit" name="login" class="btn btn-success">
                <i class="fas fa-sign-in-alt"></i> Login
            </button>
        </div>
    </form>

    <p class="text-center mt-3 text-white">
        Don't have an account? <a href="register.php">Register here</a>
    </p>

    <?php if ($error): ?>
        <div class="alert alert-danger mt-3"><?php echo $error; ?></div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>


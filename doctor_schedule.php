<?php
include 'includes/db.php';
include 'includes/header.php';

if ($_SESSION['user']['role'] != 'doctor') {
    header("Location: dashboard.php");
    exit();
}

$doctor_id = $_SESSION['user']['id'];
$schedules = $conn->query("SELECT * FROM doctor_schedule WHERE doctor_id = $doctor_id");

if (isset($_POST['add'])) {
    $date = $_POST['date'];
    $time_slot = $_POST['time_slot'];
    $conn->query("INSERT INTO doctor_schedule (doctor_id, date, time_slot) VALUES ($doctor_id, '$date', '$time_slot')");
    header("Location: doctor_schedule.php");
}
?>

<style>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap');

body {
    background: url('https://assets.entrepreneur.com/content/3x2/2000/20190517204006-GettyImages-924558574.jpeg') no-repeat center center fixed;
    background-size: cover;
    font-family: 'Poppins', sans-serif;
    margin: 0;
    padding: 20px;
    color: #1e2f25; /* dark text for contrast */
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: flex-start;
}

.main-container {
    background-color: rgba(110, 214, 164, 0.57);
    padding: 40px 50px;
    border-radius: 15px;
    max-width: 900px;
    width: 100%;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    animation: fadeInUp 1s ease forwards;
    position: relative;
}

/* Fade in up animation */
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

.schedule-logo {
    display: block;
    margin: 0 auto 30px;
    width: 110px;
    filter: drop-shadow(0 0 10px rgba(20, 90, 60, 0.8));
    animation: floatIcon 4s ease-in-out infinite;
}

@keyframes floatIcon {
    0%, 100% {
        transform: translateY(0);
    }
    50% {
        transform: translateY(-15px);
    }
}

h3 {
    text-align: center;
    font-weight: 700;
    letter-spacing: 2px;
    margin-bottom: 35px;
    color: #0e4c28;
    text-transform: uppercase;
    user-select: none;
    /* subtle underline animation */
    position: relative;
}

h3::after {
    content: '';
    display: block;
    width: 60px;
    height: 4px;
    background: #3bb273;
    margin: 12px auto 0;
    border-radius: 3px;
    animation: underlineGrow 1.2s ease forwards;
}

@keyframes underlineGrow {
    from { width: 0; }
    to { width: 60px; }
}

form {
    margin-bottom: 40px;
    transition: box-shadow 0.4s ease;
}

form:hover {
    box-shadow: 0 0 25px rgba(17, 105, 62, 0.6);
    border-radius: 15px;
}

.form-row {
    display: flex;
    gap: 20px;
    flex-wrap: wrap;
}

.form-group {
    flex: 1 1 40%; /* reduced width */
    display: flex;
    flex-direction: column;
}

label {
    font-weight: 600;
    margin-bottom: 8px;
    color: #154f28;
    user-select: none;
}

input[type="date"],
input[type="text"] {
    padding: 12px 18px; /* reduced padding */
    border: 2px solid #3bb273;
    border-radius: 12px;
    font-size: 15px;
    transition: all 0.3s ease;
    outline: none;
    color: #e6f5e9;
    background: rgba(30, 60, 40, 0.85); /* darker */
}

input[type="date"]:focus,
input[type="text"]:focus {
    border-color: #1f9d59;
    box-shadow: 0 0 10px rgba(31, 157, 89, 0.7);
    background: rgba(25, 50, 35, 0.95);
}

.btn-success {
    background: linear-gradient(135deg, #3bb273, #1f9d59);
    border: none;
    border-radius: 16px;
    padding: 15px 0;
    font-size: 18px;
    font-weight: 700;
    color: #e6f5e9;
    cursor: pointer;
    width: 100%;
    letter-spacing: 1.2px;
    box-shadow: 0 5px 15px rgba(39, 135, 74, 0.5);
    transition: background 0.4s ease, transform 0.3s ease;
    user-select: none;
    text-transform: uppercase;
}

.btn-success:hover {
    background: linear-gradient(135deg, #1f9d59, #3bb273);
    transform: scale(1.05);
    box-shadow: 0 8px 25px rgba(34, 150, 90, 0.7);
}

.list-group {
    list-style: none;
    padding: 0;
    margin: 0;
}

.list-group-item {
    background: rgba(255, 255, 255, 0.85);
    border-radius: 15px;
    margin-bottom: 15px;
    padding: 18px 25px;
    font-weight: 600;
    color: #1b3b23;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 5px 15px rgba(26, 58, 29, 0.15);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    cursor: default;
    user-select: none;
}

.list-group-item:hover {
    transform: translateX(10px);
    box-shadow: 0 8px 25px rgba(39, 135, 74, 0.4);
}

.badge {
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 700;
    user-select: none;
    transition: background-color 0.3s ease;
}

.badge-success {
    background-color: #3bb273;
    color: #e6f5e9;
    box-shadow: 0 3px 8px rgba(59, 178, 115, 0.5);
}

.badge-danger {
    background-color: #9e3b2f;
    color: #f9d6d5;
    box-shadow: 0 3px 8px rgba(158, 59, 47, 0.5);
}

/* Responsive for smaller devices */
@media (max-width: 600px) {
    .form-row {
        flex-direction: column;
    }

    .form-group {
        flex: 1 1 100%;
    }
}
</style>

<div class="main-container">
    <img src="https://static.vecteezy.com/system/resources/previews/018/914/215/original/calendar-time-schedule-icon-illustration-logo-template-turquoise-color-vector.jpg" 
         alt="Schedule Icon" class="schedule-logo">

    <h3>Manage My Schedule</h3>

    <form method="post" autocomplete="off">
        <div class="form-row">
            <div class="form-group">
                <label for="date">Date:</label>
                <input type="date" name="date" id="date" required>
            </div>
            <div class="form-group">
                <label for="time_slot">Time Slot:</label>
                <input type="text" name="time_slot" id="time_slot" placeholder="e.g., 10:00 AM - 11:00 AM" required>
            </div>
        </div>
        <button type="submit" name="add" class="btn btn-success">Add Time Slot</button>
    </form>

    <h5>Existing Slots:</h5>
    <ul class="list-group">
        <?php while ($s = $schedules->fetch_assoc()): ?>
            <li class="list-group-item" title="<?= htmlspecialchars($s['is_booked'] ? 'This slot is booked' : 'This slot is available'); ?>">
                <?= htmlspecialchars($s['date']); ?> - <?= htmlspecialchars($s['time_slot']); ?>
                <?= $s['is_booked'] ? '<span class="badge badge-danger">Booked</span>' : '<span class="badge badge-success">Available</span>'; ?>
            </li>
        <?php endwhile; ?>
    </ul>
</div>

<?php include 'includes/footer.php'; ?>

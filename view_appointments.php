<?php
include 'includes/db.php';
include 'includes/header.php';

$user = $_SESSION['user'];
$id = $user['id'];
$role = $user['role'];

if ($role == 'patient') {
    $sql = "SELECT a.*, u.name as doctor FROM appointments a
    JOIN users u ON a.doctor_id = u.id
    WHERE patient_id = $id AND a.status != 'pending'";
} else {
    $sql = "SELECT a.*, u.name as patient FROM appointments a
    JOIN users u ON a.patient_id = u.id
    WHERE doctor_id = $id AND a.status != 'pending'";
}

$appointments = $conn->query($sql);
?>

<!-- Font Awesome -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

<style>
    body {
        margin: 0;
        padding: 0;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        background: url('https://wallpapercave.com/wp/wp11040022.jpg'), linear-gradient(to right, #4e54c8, #8f94fb);
        background-blend-mode: overlay;
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        background-size: cover;
    }

    .main-container {
        width: 95%;
        max-width: 1100px;
        background: rgba(176, 90, 252, 0.55);
        backdrop-filter: blur(12px);
        border-radius: 16px;
        padding: 40px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
        margin: 50px 0;
        color: #fff;
    }

    .appointment-logo {
        display: block;
        margin: 0 auto 25px;
        width: 80px;
        animation: float 3s ease-in-out infinite;
    }

    @keyframes float {
        0%, 100% {
            transform: translateY(0);
        }
        50% {
            transform: translateY(-10px);
        }
    }

    h3 {
        text-align: center;
        font-weight: 600;
        margin-bottom: 30px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 20px;
    }

    thead {
        background: linear-gradient(to right, #5f72bd, #9b23ea);
        color: white;
    }

    thead th {
        padding: 15px;
        font-size: 1rem;
        text-transform: uppercase;
        text-align: center;
        vertical-align: middle;
    }

    tbody tr {
        background-color: rgba(255, 255, 255, 0.1);
        transition: all 0.3s ease;
    }

    tbody tr:hover {
        background-color: rgba(255, 255, 255, 0.2);
        transform: scale(1.01);
    }

    td {
        padding: 15px;
        font-size: 0.95rem;
        text-align: center;
        vertical-align: middle;
    }

    .name-badge {
        background: linear-gradient(to right, #00c6ff, #0072ff);
        padding: 10px 18px;
        border-radius: 50px;
        color: white;
        font-weight: bold;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        box-shadow: 0 4px 8px rgba(0, 114, 255, 0.3);
        font-size: 1rem;
    }

    .badge {
        padding: 8px 14px;
        border-radius: 20px;
        font-weight: bold;
        display: inline-block;
    }

    .badge-scheduled {
        background-color: #28a745;
        color: white;
    }

    .badge-cancelled {
        background-color: #dc3545;
        color: white;
    }

    .badge-secondary {
        background-color: #6c757d;
        color: white;
    }

    .btn-cancel {
        padding: 6px 12px;
        font-size: 0.85rem;
        border: none;
        border-radius: 20px;
        background-color:rgb(228, 7, 11);
        color: white;
        cursor: pointer;
        transition: background 0.3s ease;
    }

    .btn-cancel:hover {
        background-color: #ff1e2d;
    }

    @media (max-width: 768px) {
        .main-container {
            padding: 20px;
        }

        table, thead, tbody, th, td, tr {
            display: block;
            width: 100%;
        }

        thead {
            display: none;
        }

        td {
            padding: 15px;
            text-align: center;
            vertical-align: middle;
            border-bottom: 1px solid rgba(255,255,255,0.2);
        }

        td::before {
            content: attr(data-label);
            display: block;
            font-weight: bold;
            text-transform: uppercase;
            margin-bottom: 5px;
            color: #ffd;
        }

        .name-badge {
            font-size: 0.9rem;
            padding: 8px 12px;
        }
    }
</style>

<div class="main-container">
    <img src="https://cdn-icons-png.flaticon.com/512/9099/9099144.png" alt="Appointment Icon" class="appointment-logo">
    <h3>My Appointments</h3>

    <table>
        <thead>
            <tr>
                <th><?= ($role == 'patient') ? 'Doctor' : 'Patient'; ?></th>
                <th>Status</th>
                <?php if ($role == 'doctor'): ?>
                    <th>Action</th>
                <?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <?php while ($a = $appointments->fetch_assoc()):
                $status = $a['status'];
                $status_class = '';
                switch (strtolower($status)) {
                    case 'scheduled':
                        $status_class = 'badge-scheduled';
                        break;
                    case 'cancelled':
                        $status_class = 'badge-cancelled';
                        break;
                    default:
                        $status_class = 'badge-secondary';
                        break;
                }
            ?>
            <tr>
                <td data-label="<?= ($role == 'patient') ? 'Doctor' : 'Patient'; ?>">
                    <span class="name-badge">
                        <i class="fas <?= ($role == 'patient') ? 'fa-user-md' : 'fa-user'; ?>"></i>
                        <?= ($role == 'patient') ? 'Dr. ' . htmlspecialchars($a['doctor']) : htmlspecialchars($a['patient']); ?>
                    </span>
                </td>
                <td data-label="Status">
                    <span class="badge <?= $status_class ?>"><?= ucfirst($status); ?></span>
                </td>
                <?php if ($role == 'doctor'): ?>
                <td data-label="Action">
                    <?php if (strtolower($status) !== 'cancelled'): ?>
                        <a href="cancel_appointment.php?id=<?= $a['id']; ?>" class="btn-cancel">Cancel</a>
                    <?php else: ?>
                        -
                    <?php endif; ?>
                </td>
                <?php endif; ?>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</div>

<?php include 'includes/footer.php'; ?>


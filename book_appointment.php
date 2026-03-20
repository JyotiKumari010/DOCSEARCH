<?php
session_start();
include 'connection.php'; // Include your DB connection

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?error=login_required");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $doctor_id = $_POST['doctor_id'] ?? '';
    $patient_name = $_POST['patient_name'] ?? '';
    $patient_email = $_POST['patient_email'] ?? '';
    $appointment_date = $_POST['appointment_date'] ?? '';

    if (!$doctor_id || !$patient_name || !$patient_email || !$appointment_date) {
        echo "<script>
                alert('All fields are required.');
                window.history.back();
              </script>";
        exit;
    }

    $stmt = $conn->prepare("INSERT INTO appointments (doctor_id, patient_name, patient_email, appointment_date) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $doctor_id, $patient_name, $patient_email, $appointment_date);

    if ($stmt->execute()) {
        echo "<script>
                alert('Appointment booked successfully!');
                window.location.href = 'doctor_profile.php?id=" . htmlspecialchars($doctor_id) . "';
              </script>";
        exit;
    } else {
        echo "<script>
                alert('Failed to book appointment. Please try again.');
                window.history.back();
              </script>";
        exit;
    }
} else {
    header("Location: index.php");
    exit;
}
?>

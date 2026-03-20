<?php
session_start();
include 'connection.php';

$pageTitle = "Doctor Profile | FindADoc";
$active = "";

$doctor_id = $_GET['id'] ?? '';
if (!$doctor_id || !is_numeric($doctor_id)) {
    echo "<p>Invalid doctor ID.</p>";
    exit;
}

// Fetch doctor data
$stmt = $conn->prepare("SELECT * FROM doctors WHERE id = ?");
$stmt->bind_param("i", $doctor_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "<p>Doctor not found.</p>";
    exit;
}

$doctor = $result->fetch_assoc();

include 'nav.php';
?>

<div class="container py-5 px-3 px-md-5" style="min-height: 70vh; background:#f0f9f0; max-width: 900px;">
  <h2 class="mb-4" style="color:#145214; font-weight:700;">Dr. <?= htmlspecialchars($doctor['name']); ?> - Profile</h2>

  <table style="width:100%; border-collapse: collapse; background:#fff; box-shadow:0 2px 8px rgba(0,0,0,0.05); border-radius: 8px; overflow: hidden;">
    <tr style="background:#3fbf3f; color:#fff; font-weight:700;">
      <th style="padding: 12px; width: 30%;">Field</th>
      <th style="padding: 12px;">Details</th>
    </tr>

    <?php
      $fields = [
        'Doctor Name' => 'Dr. ' . $doctor['name'],
        'Qualification' => $doctor['qualification'] ?? 'Not provided',
        'Hospital / Clinic Name' => $doctor['clinic_name'] ?? 'Not provided',
        'Area' => $doctor['area'] ?? 'Not provided',
        'City' => $doctor['city'],
        'District' => $doctor['district'] ?? 'Not provided',
        'State' => $doctor['state'] ?? 'Not provided',
        'PIN' => $doctor['pin'] ?? 'Not provided',
        'Phone No' => $doctor['phone'],
        'WhatsApp No' => $doctor['whatsapp'] ?? 'Not provided',
        'Email ID' => $doctor['email'] ?? 'Not provided',
      ];

      foreach ($fields as $label => $value): ?>
        <tr>
          <td style="padding: 12px; font-weight:600; border-bottom: 1px solid #ddd;"><?= $label; ?></td>
          <td style="padding: 12px; border-bottom: 1px solid #ddd;"><?= htmlspecialchars($value); ?></td>
        </tr>
    <?php endforeach; ?>

    <tr>
      <td style="padding: 12px; font-weight:600; border-bottom: 1px solid #ddd;">Website</td>
      <td style="padding: 12px; border-bottom: 1px solid #ddd;">
        <?php if (!empty($doctor['website'])): ?>
          <a href="<?= htmlspecialchars($doctor['website']); ?>" target="_blank" rel="noopener" style="color:#3fbf3f; font-weight:600;"><?= htmlspecialchars($doctor['website']); ?></a>
        <?php else: ?>
          Not provided
        <?php endif; ?>
      </td>
    </tr>

    <tr>
      <td style="padding: 12px; font-weight:600; border-bottom: 1px solid #ddd;">Google Location</td>
      <td style="padding: 12px; border-bottom: 1px solid #ddd;">
        <?php if (!empty($doctor['google_location'])): ?>
          <a href="<?= htmlspecialchars($doctor['google_location']); ?>" target="_blank" rel="noopener" style="color:#3fbf3f; font-weight:600;">View on Google Maps</a>
        <?php else: ?>
          Not provided
        <?php endif; ?>
      </td>
    </tr>

    <tr>
      <td style="padding: 12px; font-weight:600; vertical-align: top;">Doctor </td>
      <td style="padding: 12px;">
        <?php
          $photoPath = !empty($doctor['photo']) ? 'admin/uploads/doctors/' . htmlspecialchars($doctor['photo']) : 'default-doctor.jpg';
          if (!file_exists($photoPath)) {
              $photoPath = 'default-doctor.jpg';
          }
        ?>
        <img src="<?= $photoPath ?>" alt="Photo of Dr. <?= htmlspecialchars($doctor['name']); ?>" style="max-width: 200px; border-radius: 8px;">
      </td>
    </tr>

    <tr>
      <td style="padding: 12px; font-weight:600; vertical-align: top;">About Doctor</td>
      <td style="padding: 12px; white-space: pre-wrap;"><?= htmlspecialchars($doctor['about'] ?? 'No description available.'); ?></td>
    </tr>
  </table>

  <hr style="margin: 2rem 0; border-color: #3fbf3f;">

  <h3 style="color:#145214; font-weight:700;">Book Appointment</h3>

  <?php if (isset($_SESSION['user_id'])): ?>
    <form action="book_appointment.php" method="post" style="max-width: 700px; background:#fff; padding:20px; border-radius:8px; box-shadow:0 2px 8px rgba(0,0,0,0.05);">
      <input type="hidden" name="doctor_id" value="<?= htmlspecialchars($doctor['id']); ?>">

      <div class="mb-3">
        <label for="patient_name" style="font-weight:600; color:#2f7a2f;">Your Name</label>
        <input type="text" name="patient_name" id="patient_name" class="form-control" required>
      </div>

      <div class="mb-3">
        <label for="patient_email" style="font-weight:600; color:#2f7a2f;">Your Email</label>
        <input type="email" name="patient_email" id="patient_email" class="form-control" required>
      </div>

      <div class="mb-3">
        <label for="appointment_date" style="font-weight:600; color:#2f7a2f;">Appointment Date</label>
        <input type="date" name="appointment_date" id="appointment_date" class="form-control" required min="<?= date('Y-m-d'); ?>">
      </div>

      <button type="submit" style="background-color:#3fbf3f; border:none; font-weight:600; color:#fff; padding: 10px 20px; cursor:pointer;">Book Appointment</button>
    </form>
  <?php else: ?>
    <p style="color:#b22; font-weight:bold;">
      You must <a href="login.php" style="color:#3fbf3f; font-weight:700;">Login</a> or
      <a href="signup.php" style="color:#3fbf3f; font-weight:700;">Sign Up</a> before booking an appointment.
    </p>
  <?php endif; ?>
</div>

<?php include 'footer.php'; ?>

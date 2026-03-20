<?php
include 'connection.php';

$speciality = $_GET['speciality'] ?? '';
$city = $_GET['city'] ?? '';

if (!$speciality || !$city) {
    echo "<p>Please select both speciality and city.</p>";
    exit;
}

// Query to match both city and speciality
$query = "SELECT * FROM doctors WHERE speciality = ? AND city = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("ss", $speciality, $city);
$stmt->execute();
$result = $stmt->get_result();

$pageTitle = "Search Results | FindADoc";
$active = "Search";  // Set active page for nav
include 'nav.php';
?>

<div class="container py-5 px-3 px-md-5" style="min-height: 70vh; background:#f0f9f0;">
  <h2 class="mb-4" style="color:#145214; font-weight:700;">
    Search Results for "<?= htmlspecialchars(ucfirst($speciality)) ?>" in "<?= htmlspecialchars(ucfirst($city)) ?>"
  </h2>

  <?php if ($result->num_rows > 0): ?>
    <?php while ($row = $result->fetch_assoc()): ?>
      <div class="doctor-card mb-4 p-4 bg-white rounded" style="border-left:5px solid #3fbf3f; box-shadow:0 2px 8px rgba(0,0,0,0.05);">
        <h5 style="color:#2f7a2f; font-weight:600;">Dr. <?= htmlspecialchars($row['name']); ?></h5>
        <p><strong>Qualification:</strong> <?= htmlspecialchars($row['qualification']); ?></p>
        <p><strong>Speciality:</strong> <?= htmlspecialchars($row['speciality']); ?></p>
        <p><strong>City:</strong> <?= htmlspecialchars($row['city']); ?></p>
        <p><strong>Phone:</strong> <?= htmlspecialchars($row['phone']); ?></p>
        <p><strong>Experience:</strong> <?= htmlspecialchars($row['experience']); ?> years</p>
        <a href="doctor_profile.php?id=<?= urlencode($row['id']); ?>" 
           class="btn btn-success mt-3" 
           style="background-color:#3fbf3f; border:none; font-weight:600;">
           View Profile
        </a>
      </div>
    <?php endwhile; ?>
  <?php else: ?>
    <p class="no-results" style="color:#b22; font-weight:bold;">No doctors found matching your search.</p>
  <?php endif; ?>
</div>

<?php include 'footer.php'; ?>

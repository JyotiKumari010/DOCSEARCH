<?php
include 'connection.php';

$pageTitle = 'Contact | FindADoc';
$active = 'Contact';

$messageSent = false;
$errorMsg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name && $email && $message) {
        $stmt = $conn->prepare("INSERT INTO contacts (name, email, message) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $message);

        if ($stmt->execute()) {
            $messageSent = true;
        } else {
            $errorMsg = "Error: Could not save your message. Please try again.";
        }
        $stmt->close();
    } else {
        $errorMsg = "Please fill in all the fields.";
    }
}

include 'nav.php';
?>

<div class="container contact-section py-5" style="max-width:700px;">
  <h2 style="color:#145214; font-weight:700; margin-bottom:1rem;">Contact Us</h2>

  <?php if ($messageSent): ?>
    <div class="alert alert-success" role="alert">
      Your message has been sent successfully. Thank you!<br>
      
    </div>

    <script>
      setTimeout(function() {
        window.location.href = 'index.php';
      }, 4000); // 4000 milliseconds = 4 seconds
    </script>

  <?php else: ?>
    <?php if ($errorMsg): ?>
      <div class="alert alert-danger" role="alert">
        <?= htmlspecialchars($errorMsg) ?>
      </div>
    <?php endif; ?>

    <form action="" method="POST">
      <div class="mb-3">
        <label class="form-label" for="name">Your Name</label>
        <input type="text" id="name" name="name" class="form-control rounded" required value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
      </div>
      <div class="mb-3">
        <label class="form-label" for="email">Your Email</label>
        <input type="email" id="email" name="email" class="form-control rounded" required value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
      </div>
      <div class="mb-3">
        <label class="form-label" for="message">Your Message</label>
        <textarea id="message" name="message" rows="4" class="form-control rounded" required><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea>
      </div>
      <button type="submit" class="btn btn-primary w-100" style="background:#2f7a2f; border:none;">Send Message</button>
    </form>
  <?php endif; ?>
</div>

<?php include 'footer.php'; ?>

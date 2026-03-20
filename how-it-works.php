<?php
include 'connection.php';
$pageTitle = 'How It Works | FindADoc';
$active = 'HowItWorks';

include 'nav.php';
?>
<div class="container py-5">
  <h1 class="text-center" style="color:#145214; font-weight:700;">How It Works</h1>
  <?php
  $steps = [
    ['icon'=>'fas fa-user-md','title'=>'Step 1: Select Specialty & City','desc'=>'Choose your specialty and city to view available doctors.'],
    ['icon'=>'fas fa-search-location','title'=>'Step 2: Search & Explore','desc'=>'Browse doctor profiles, view consultations, and check details.'],
    ['icon'=>'fas fa-calendar-check','title'=>'Step 3: Book an Appointment','desc'=>'Pick a time and book directly via the doctor’s preferred method.'],
  ];
  foreach($steps as $s): ?>
    <div class="step mb-4 p-4 bg-white rounded" style="border-left:5px solid #3fbf3f; box-shadow:0 2px 8px rgba(0,0,0,0.05);">
      <h4 style="color:#2f7a2f; font-weight:600;"><i class="<?= $s['icon'] ?> me-2"></i><?= $s['title'] ?></h4>
      <p><?= $s['desc'] ?></p>
    </div>
  <?php endforeach; ?>
</div>
<?php include 'footer.php'; ?>

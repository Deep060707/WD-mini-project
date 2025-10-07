<?php
session_start();
if (!isset($_SESSION['ct_user'])) {
    header('Location: /k/login.php?redirect=1');
    exit;
}
include __DIR__ . '/includes/header.php'; ?>
<section class="content">
    <h1>Dashboard</h1>
    <div class="grid cols-3">
        <div class="card"><h2>Upcoming Trips</h2><ul><li>Goa – 12 Nov</li><li>Manali – 05 Dec</li></ul></div>
        <div class="card"><h2>Recent Bookings</h2><ul><li>#BK1023 – Jaipur</li><li>#BK1021 – Kutch</li></ul></div>
        <div class="card"><h2>Latest Events</h2><ul><li>Travel Expo</li><li>Backpacking 101</li></ul></div>
    </div>
</section>
<?php include __DIR__ . '/includes/footer.php'; ?>


<?php include __DIR__ . '/includes/header.php'; ?>
<article class="content">
    <h1>My Profile</h1>
    <section class="grid" style="grid-template-columns:1fr 2fr;gap:16px">
        <div class="card"><h2>Details</h2><p>Name: Jane Doe</p><p>Email: jane@example.com</p></div>
        <form class="card">
            <h2>Edit Profile</h2>
            <label>Phone<input type="tel" value="9876543210"></label>
            <label>Preferred Destination<input type="text" value="Ladakh"></label>
            <button class="cta" type="button">Save</button>
        </form>
    </section>
</article>
<?php include __DIR__ . '/includes/footer.php'; ?>


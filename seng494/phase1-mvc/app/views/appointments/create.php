<h1>New appointment</h1>

<form method="post" action="<?= e(url('appointments')) ?>" class="card" novalidate>
    <?php require __DIR__ . '/_form.php'; ?>
    <div class="form-actions">
        <button type="submit" class="btn">Book appointment</button>
        <a href="<?= e(url('appointments')) ?>">Cancel</a>
    </div>
</form>

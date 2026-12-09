<h1>Edit appointment #<?= e($appointment['id']) ?></h1>

<form method="post" action="<?= e(url("appointments/{$appointment['id']}")) ?>" class="card" novalidate>
    <?php require __DIR__ . '/_form.php'; ?>
    <div class="form-actions">
        <button type="submit" class="btn">Save changes</button>
        <a href="<?= e(url('appointments')) ?>">Cancel</a>
    </div>
</form>

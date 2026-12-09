<h1>Staff log in</h1>

<form method="post" action="<?= e(url('login')) ?>" class="card narrow" novalidate>
    <?= csrf_field() ?>
    <label>Email
        <input type="email" name="email" required autofocus value="<?= old('email') ?>">
        <?php if (isset($errors['email'])): ?><span class="field-error"><?= e($errors['email']) ?></span><?php endif; ?>
    </label>
    <label>Password
        <input type="password" name="password" required>
        <?php if (isset($errors['password'])): ?><span class="field-error"><?= e($errors['password']) ?></span><?php endif; ?>
    </label>
    <div class="form-actions">
        <button type="submit" class="btn">Log in</button>
    </div>
</form>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? 'Clinic') ?> · <?= e(config('app_name')) ?></title>
    <link rel="stylesheet" href="<?= e(url('css/app.css')) ?>">
</head>
<body>
<header class="topbar">
    <a class="brand" href="<?= e(url('appointments')) ?>"><?= e(config('app_name')) ?></a>
    <nav>
        <a href="<?= e(url('appointments')) ?>">Appointments</a>
        <?php if (Auth::check()): ?>
            <a href="<?= e(url('appointments/create')) ?>">New appointment</a>
            <span class="muted">Hi, <?= e(Auth::user()['name']) ?></span>
            <form method="post" action="<?= e(url('logout')) ?>" class="inline">
                <?= csrf_field() ?>
                <button type="submit" class="link">Log out</button>
            </form>
        <?php else: ?>
            <a href="<?= e(url('login')) ?>">Log in</a>
        <?php endif; ?>
    </nav>
</header>

<main class="container">
    <?php if ($msg = Session::pull('success')): ?>
        <div class="alert success"><?= e($msg) ?></div>
    <?php endif; ?>
    <?php if ($msg = Session::pull('error')): ?>
        <div class="alert error"><?= e($msg) ?></div>
    <?php endif; ?>

<div class="page-head">
    <h1>Appointments</h1>
    <?php if (Auth::check()): ?>
        <a class="btn" href="<?= e(url('appointments/create')) ?>">+ New appointment</a>
    <?php endif; ?>
</div>

<?php if (empty($appointments)): ?>
    <p class="muted">No appointments yet.</p>
<?php else: ?>
    <table>
        <thead>
        <tr>
            <th>Date</th>
            <th>Time</th>
            <th>Patient</th>
            <th>Phone</th>
            <th>Doctor</th>
            <th>Reason</th>
            <th>Status</th>
            <?php if (Auth::check()): ?><th></th><?php endif; ?>
        </tr>
        </thead>
        <tbody>
        <?php foreach ($appointments as $a): ?>
            <tr>
                <td><?= e($a['appointment_date']) ?></td>
                <td><?= e(substr($a['appointment_time'], 0, 5)) ?></td>
                <td><?= e($a['patient_name']) ?></td>
                <td><?= e($a['patient_phone']) ?></td>
                <td><?= e($a['doctor_name']) ?><br><small class="muted"><?= e($a['specialty']) ?></small></td>
                <td><?= e($a['reason']) ?></td>
                <td><span class="badge <?= e($a['status']) ?>"><?= e($a['status']) ?></span></td>
                <?php if (Auth::check()): ?>
                    <td class="actions">
                        <a href="<?= e(url("appointments/{$a['id']}/edit")) ?>">Edit</a>
                        <form method="post" action="<?= e(url("appointments/{$a['id']}/delete")) ?>"
                              class="inline" onsubmit="return confirm('Delete this appointment?');">
                            <?= csrf_field() ?>
                            <button type="submit" class="link danger">Delete</button>
                        </form>
                    </td>
                <?php endif; ?>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
<?php endif; ?>

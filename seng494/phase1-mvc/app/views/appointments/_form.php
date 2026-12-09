<?php
/**
 * Shared form fields for create and edit.
 * $appointment holds the saved values on edit (empty array on create);
 * old() prefers the values the user just typed if validation failed.
 */
$appointment ??= [];
$selectedDoctor = old('doctor_id', $appointment['doctor_id'] ?? '');
$selectedStatus = old('status', $appointment['status'] ?? 'scheduled');
$field = fn (string $name) => isset($errors[$name])
    ? '<span class="field-error">' . e($errors[$name]) . '</span>' : '';
?>
<?= csrf_field() ?>

<label>Doctor
    <select name="doctor_id" required>
        <option value="">— choose —</option>
        <?php foreach ($doctors as $d): ?>
            <option value="<?= e($d['id']) ?>" <?= (string) $d['id'] === $selectedDoctor ? 'selected' : '' ?>>
                <?= e($d['name']) ?> (<?= e($d['specialty']) ?>)
            </option>
        <?php endforeach; ?>
    </select>
    <?= $field('doctor_id') ?>
</label>

<label>Patient name
    <input type="text" name="patient_name" maxlength="100" required
           value="<?= old('patient_name', $appointment['patient_name'] ?? '') ?>">
    <?= $field('patient_name') ?>
</label>

<label>Patient phone
    <input type="tel" name="patient_phone" maxlength="20" required
           value="<?= old('patient_phone', $appointment['patient_phone'] ?? '') ?>">
    <?= $field('patient_phone') ?>
</label>

<div class="row">
    <label>Date
        <input type="date" name="appointment_date" required
               value="<?= old('appointment_date', $appointment['appointment_date'] ?? '') ?>">
        <?= $field('appointment_date') ?>
    </label>
    <label>Time
        <input type="time" name="appointment_time" min="08:00" max="16:30" step="1800" required
               value="<?= e(substr(html_entity_decode(old('appointment_time', $appointment['appointment_time'] ?? '')), 0, 5)) ?>">
        <?= $field('appointment_time') ?>
    </label>
</div>

<label>Reason (optional)
    <input type="text" name="reason" maxlength="255"
           value="<?= old('reason', $appointment['reason'] ?? '') ?>">
    <?= $field('reason') ?>
</label>

<label>Status
    <select name="status">
        <?php foreach (Appointment::STATUSES as $s): ?>
            <option value="<?= e($s) ?>" <?= $s === $selectedStatus ? 'selected' : '' ?>><?= e(ucfirst($s)) ?></option>
        <?php endforeach; ?>
    </select>
    <?= $field('status') ?>
</label>
